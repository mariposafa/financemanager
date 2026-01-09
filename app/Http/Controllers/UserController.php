<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\News;

class UserController extends Controller
{

    public function dashboard()
{
    $totalIncome = Auth::user()->transactions()->where('type', 'income')->sum('amount');
    $totalExpense = Auth::user()->transactions()->where('type', 'expense')->sum('amount');
    $balance = $totalIncome - $totalExpense;
    $transactionCount = Auth::user()->transactions()->count();

    $incomeCategories = Category::where('type', 'income')->get();
    $expenseCategories = Category::where('type', 'expense')->get();

    // 📰 Ambil 2 berita terbaru dari tabel 'news'
    $latestNews = \App\Models\News::latest()->take(2)->get();

    // 🔁 Kirim semua data ke view
    return view('user.dashboard', compact(
        'totalIncome',
        'totalExpense',
        'balance',
        'transactionCount',
        'incomeCategories',
        'expenseCategories',
        'latestNews' 
    ));
}


    public function transactions(Request $request)
    {
        $query = Auth::user()->transactions()->with('category');

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        if ($request->has('sort_by')) {
            $sortBy = $request->sort_by;
            $sortDir = $request->get('sort_dir', 'desc');
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->latest('date');
        }

        $transactions = $query->paginate(20);

        // ✅ Add these:
        $incomeCategories = Category::where('type', 'income')->get();
        $expenseCategories = Category::where('type', 'expense')->get();

        return view('user.transactions', compact('transactions', 'incomeCategories', 'expenseCategories'));
    }


    public function storeTransaction(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        Transaction::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'type' => $request->type,
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Created Transaction',
            'description' => "Added {$request->type} transaction of Rp " . number_format($request->amount, 0, ',', '.'),
        ]);

        return back()->with('success', 'Transaction added successfully');
    }


    public function updateTransaction(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $transaction->update([
            'date' => $request->date,
            'type' => $request->type,
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Updated Transaction',
            'description' => "Updated transaction #{$transaction->id}",
        ]);

        return back()->with('success', 'Transaction updated successfully');
    }

    public function deleteTransaction(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted Transaction',
            'description' => "Deleted transaction #{$transaction->id}",
        ]);

        return back()->with('success', 'Transaction deleted successfully');
    }

    public function exportTransactions(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'nullable|in:income,expense',
        ]);

        $query = Auth::user()->transactions()
            ->whereBetween('date', [$request->start_date, $request->end_date]);

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $transactions = $query->orderBy('date')->get();

        $csv = "Date,Type,Category,Amount,Notes\n";
        foreach ($transactions as $t) {
            $csv .= "{$t->date},{$t->type},{$t->category},{$t->amount},\"{$t->notes}\"\n";
        }

        $filename = "transactions_" . date('Y-m-d') . ".csv";

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ]);
    }

    public function analytics(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|in:1m,3m,6m,1y,3y,5y,10y,all',
        ]);

        $now = Carbon::now();
        switch ($validated['period']) {
            case '1m':
                $start = $now->copy()->subMonthsNoOverflow(1)->startOfDay();
                break;
            case '3m':
                $start = $now->copy()->subMonthsNoOverflow(3)->startOfDay();
                break;
            case '6m':
                $start = $now->copy()->subMonthsNoOverflow(6)->startOfDay();
                break;
            case '1y':
                $start = $now->copy()->subYear()->startOfDay();
                break;
            case '3y':
                $start = $now->copy()->subYears(3)->startOfDay();
                break;
            case '5y':
                $start = $now->copy()->subYears(5)->startOfDay();
                break;
            case '10y':
                $start = $now->copy()->subYears(10)->startOfDay();
                break;
            case 'all':
                $start = null;
                break;
            default:
                $start = $now->copy()->subYear()->startOfDay();
        }

        $query = Auth::user()->transactions();
        if ($start) {
            $query->whereBetween('date', [$start, $now]);
        }
        $data = $query
            ->select(
                DB::raw('DATE(date) as bucket'),
                DB::raw('SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense')
            )
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        $labels = $data->pluck('bucket');
        $income = $data->pluck('income');
        $expense = $data->pluck('expense');

        // Debug logging
        Log::info('Analytics request', [
            'user_id' => Auth::id(),
            'period' => $validated['period'],
            'start' => $start,
            'end' => $now,
            'data_count' => $data->count(),
            'labels' => $labels->toArray(),
            'income' => $income->toArray(),
            'expense' => $expense->toArray()
        ]);

        return response()->json([
            'labels' => $labels,
            'income' => $income,
            'expense' => $expense,
        ]);
    }

    public function reports(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', 'this_year');
        $start = $end = null;

        if ($period === 'this_year') {
            $start = Carbon::now()->startOfYear();
            $end = Carbon::now()->endOfYear();
        } elseif ($period === 'last_year') {
            $start = Carbon::now()->subYear()->startOfYear();
            $end = Carbon::now()->subYear()->endOfYear();
        } elseif ($period === 'custom' && $request->has(['start', 'end'])) {
            $start = Carbon::parse($request->start);
            $end = Carbon::parse($request->end);
        }

        $monthly = $user->transactions()
            ->when($start && $end, fn($q) => $q->whereBetween('date', [$start, $end]))
            ->selectRaw('DATE_FORMAT(date, "%Y-%m") as month, 
                        SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income, 
                        SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $expenseBreakdown = $user->transactions()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, SUM(transactions.amount) as total')
            ->where('transactions.type', 'expense')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        $incomeBreakdown = $user->transactions()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category, SUM(transactions.amount) as total')
            ->where('transactions.type', 'income')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        // Return JSON for dynamic updates
        if ($request->ajax()) {
            return response()->json([
                'labels' => $monthly->pluck('month'),
                'income' => $monthly->pluck('income'),
                'expense' => $monthly->pluck('expense'),
            ]);
        }

        return view('user.reports', compact('monthly', 'expenseBreakdown', 'incomeBreakdown'));
    }

    public function reportsData(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', 'this_year');
        $start = $request->get('start');
        $end = $request->get('end');

        // Determine date range
        if ($period === 'last_year') {
            $startDate = Carbon::now()->subYear()->startOfYear();
            $endDate = Carbon::now()->subYear()->endOfYear();
        } elseif ($period === 'custom' && $start && $end) {
            $startDate = Carbon::parse($start)->startOfDay();
            $endDate = Carbon::parse($end)->endOfDay();
        } else { // default: this year
            $startDate = Carbon::now()->startOfYear();
            $endDate = Carbon::now()->endOfYear();
        }

        // Query the monthly income & expense totals
        $monthly = $user->transactions()
            ->selectRaw('DATE_FORMAT(date, "%Y-%m") as month, 
                        SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income, 
                        SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense')
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        return response()->json([
            'labels' => $monthly->pluck('month'),
            'income' => $monthly->pluck('income'),
            'expense' => $monthly->pluck('expense'),
        ]);
    }

    // 🧾 Show all budgets and current spending
    public function budgeting()
    {
        $user = Auth::user();

        // Get all budgets
        $budgets = DB::table('budgets')
            ->join('categories', 'budgets.category_id', '=', 'categories.id')
            ->where('budgets.user_id', $user->id)
            ->select('budgets.*', 'categories.name as category_name')
            ->orderBy('categories.name')
            ->get();

        // Get all categories for dropdown
        $categories = DB::table('categories')->where('type', 'expense')->get();

        // Calculate total spending per category (for current month)
        $currentMonth = Carbon::now()->format('Y-m');
        $spending = DB::table('transactions')
            ->select('category_id', DB::raw('SUM(amount) as total_spent'))
            ->where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$currentMonth])
            ->groupBy('category_id')
            ->get()
            ->keyBy('category_id');

        return view('user.budgeting', compact('budgets', 'categories', 'spending'));
    }


    // ➕ Add new budget
    public function storeBudget(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'period' => 'required|in:monthly,yearly',
            'amount' => 'required|numeric|min:0',
        ]);

        DB::table('budgets')->insert([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'period' => $request->period,
            'amount' => $request->amount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Budget added successfully.');
    }


    // ✏️ Update existing budget
    public function updateBudget(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'period' => 'required|in:monthly,yearly',
            'amount' => 'required|numeric|min:0',
        ]);

        DB::table('budgets')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->update([
                'category_id' => $request->category_id,
                'period' => $request->period,
                'amount' => $request->amount,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Budget updated successfully.');
    }


    // 🗑️ Delete a budget
    public function deleteBudget($id)
    {
        DB::table('budgets')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Budget deleted successfully.');
    }

    // 🏦 Show Savings Goals
    public function savingsGoals()
    {
        $goals = DB::table('savings_goals')
            ->where('user_id', Auth::id())
            ->orderBy('deadline', 'asc')
            ->get();

        return view('user.savings', compact('goals'));
    }

    // ➕ Add new goal
    public function storeGoal(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
        ]);

        DB::table('savings_goals')->insert([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'target_amount' => $request->target_amount,
            'current_amount' => $request->current_amount ?? 0,
            'deadline' => $request->deadline,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'New savings goal added!');
    }


    // ✏️ Update goal
    public function updateGoal(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
        ]);

        DB::table('savings_goals')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->update([
                'title' => $request->title,
                'target_amount' => $request->target_amount,
                'current_amount' => $request->current_amount ?? 0,
                'deadline' => $request->deadline,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Goal updated successfully.');
    }

    // 🗑️ Delete goal
    public function deleteGoal($id)
    {
        DB::table('savings_goals')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Goal deleted.');
    }

}
<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class UserController extends Controller
{
    public function dashboard()
    {
        $totalIncome = Auth::user()->transactions()->where('type', 'income')->sum('amount');
        $totalExpense = Auth::user()->transactions()->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $transactionCount = Auth::user()->transactions()->count();

        return view('user.dashboard', compact('totalIncome', 'totalExpense', 'balance', 'transactionCount'));
    }

    public function transactions(Request $request)
    {
        $query = Auth::user()->transactions();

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

        return view('user.transactions', compact('transactions'));
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        Transaction::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'type' => $request->type,
            'category' => $request->category,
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
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $transaction->update($request->all());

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
}
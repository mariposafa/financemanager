<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoleRequest;
use App\Models\ActivityLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\News; 

class AdminController extends Controller
{
    public function dashboard()
    {
        $userCount = User::where('role', 'user')->count();
        $totalIncome = Transaction::where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');
        $transactionCount = Transaction::count();

        $monthlyData = Transaction::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income'),
            DB::raw('SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense')
        )
        ->whereYear('date', date('Y'))
        ->groupBy('month')
        ->get();

        $users = User::where('role', 'user')->orderBy('name')->get();

        // ✅ Tambahkan ini untuk ambil berita terbaru
        $latestNews = News::latest()->take(2)->get();

        // ✅ Kirim juga $latestNews ke view
        return view('admin.dashboard', compact(
            'userCount',
            'totalIncome',
            'totalExpense',
            'transactionCount',
            'monthlyData',
            'users',
            'latestNews'
        ));
    }

    public function analytics(Request $request)
    {
        $validated = $request->validate([
            'period' => 'required|in:1m,3m,6m,1y,3y,5y,10y,all',
            'user_id' => 'nullable',
        ]);

        $now = Carbon::now();
        switch ($validated['period']) {
            case '1m': $start = $now->copy()->subMonthsNoOverflow(1)->startOfDay(); break;
            case '3m': $start = $now->copy()->subMonthsNoOverflow(3)->startOfDay(); break;
            case '6m': $start = $now->copy()->subMonthsNoOverflow(6)->startOfDay(); break;
            case '1y': $start = $now->copy()->subYear()->startOfDay(); break;
            case '3y': $start = $now->copy()->subYears(3)->startOfDay(); break;
            case '5y': $start = $now->copy()->subYears(5)->startOfDay(); break;
            case '10y': $start = $now->copy()->subYears(10)->startOfDay(); break;
            case 'all': $start = null; break;
            default: $start = $now->copy()->subYear()->startOfDay();
        }

        $query = Transaction::query();
        if ($start) $query->whereBetween('date', [$start, $now]);
        if ($request->filled('user_id') && $request->user_id !== 'all') {
            $query->where('user_id', $request->user_id);
        }

        $data = $query->select(
            DB::raw('DATE(date) as bucket'),
            DB::raw('SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income'),
            DB::raw('SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense')
        )
        ->groupBy('bucket')
        ->orderBy('bucket')
        ->get();

        return response()->json([
            'labels' => $data->pluck('bucket'),
            'income' => $data->pluck('income'),
            'expense' => $data->pluck('expense'),
        ]);
    }

    public function users()
    {
        $users = User::where('role', 'user')->withCount('transactions')->get();
        $requests = RoleRequest::where('requested_role', 'user')
            ->where('status', 'pending')
            ->with('requester')
            ->get();

        return view('admin.users', compact('users', 'requests'));
    }

    public function promoteUser(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if ($user) {
            $user->update(['role' => 'user']);
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Promoted to User',
                'description' => "Promoted {$user->email} to user role",
            ]);
            return back()->with('success', 'User promoted successfully');
        }

        $generatedName = explode('@', $request->email)[0];
        $user = User::create([
            'name' => $generatedName,
            'email' => $request->email,
            'role' => 'user',
            'password' => Hash::make(Str::random(32)),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Created and Promoted to User',
            'description' => "Created user {$user->email} and set role to user",
        ]);

        return back()->with('success', 'User created and promoted successfully');
    }

    public function approveRequest(RoleRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update(['role' => 'user']);
        } else {
            $generatedName = explode('@', $request->email)[0];
            $user = User::create([
                'name' => $generatedName,
                'email' => $request->email,
                'role' => 'user',
                'password' => Hash::make(Str::random(32)),
            ]);
        }

        $request->update(['status' => 'approved']);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Approved User Request',
            'description' => "Approved {$request->email} as user",
        ]);

        return back()->with('success', 'Request approved');
    }

    public function denyRequest(RoleRequest $request)
    {
        $request->update(['status' => 'denied']);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Denied User Request',
            'description' => "Denied {$request->email} for user role",
        ]);

        return back()->with('success', 'Request denied');
    }

    public function transactions(Request $request)
    {
        $users = User::where('role', 'user')->get();
        $incomeCategories = Category::where('type', 'income')->get();
        $expenseCategories = Category::where('type', 'expense')->get();

        $query = Transaction::with(['user', 'category'])->latest();

        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->type) $query->where('type', $request->type);

        $transactions = $query->paginate(10);

        return view('admin.transactions', compact(
            'transactions',
            'users',
            'incomeCategories',
            'expenseCategories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        Transaction::create($validated);
        return back()->with('success', '✅ Transaction added successfully!');
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $transaction->update($validated);
        return back()->with('success', '✅ Transaction updated successfully!');
    }

    public function delete($id)
    {
        Transaction::findOrFail($id)->delete();
        return back()->with('success', '🗑 Transaction deleted successfully!');
    }

    public function activityLogs()
    {
        $logs = ActivityLog::whereHas('user', fn($q) => $q->where('role', 'user'))
            ->with('user')->latest()->paginate(50);

        return view('admin.activity-logs', compact('logs'));
    }

    public function deleteUser(User $user)
    {
        if ($user->role !== 'user') return back()->with('error', 'Can only delete user accounts');
        if ($user->id === Auth::id()) return back()->with('error', 'Cannot delete your own account');

        $email = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted User Account',
            'description' => "Deleted user account: {$email}",
        ]);

        return back()->with('success', 'User account deleted successfully');
    }

   public function financialReport()
{
    // Ambil data income tertinggi
    $incomes = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select(
            'users.name',
            DB::raw('SUM(CASE WHEN transactions.type = "income" THEN amount ELSE 0 END) AS total_income')
        )
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_income')
        ->limit(10)
        ->get();

    // Ambil data expense tertinggi
    $expenses = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select(
            'users.name',
            DB::raw('SUM(CASE WHEN transactions.type = "expense" THEN amount ELSE 0 END) AS total_expense')
        )
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_expense')
        ->limit(10)
        ->get();

    // Untuk chart: hanya income dan expense
    $chartData = $incomes->take(3)->map(fn($u) => [
        'name' => $u->name,
        'income' => $u->total_income,
        'expense' => $expenses->where('name', $u->name)->first()->total_expense ?? 0,
    ]);

    // Kirim data ke view
    return view('admin.financial-report', compact('incomes', 'expenses', 'chartData'));
}


    public function categories()
    {
        $categories = Category::orderBy('type')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'type' => 'required|in:income,expense',
        ]);

        Category::create($request->only('name', 'type'));
        return back()->with('success', 'Category added successfully!');
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'type' => 'required|in:income,expense',
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->only('name', 'type'));

        return back()->with('success', 'Category updated successfully!');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Category deleted successfully!');
    }
    public function index()
    {
        $news = News::latest()->paginate(6);
        return view('admin.news', compact('news'));

    }

    // ✅ Halaman detail berita admin
    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news-show', compact('news'));
    }

}

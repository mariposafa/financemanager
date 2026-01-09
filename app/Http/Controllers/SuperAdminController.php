<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoleRequest;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $adminCount = User::where('role', 'admin')->count();
        $userCount = User::where('role', 'user')->count();
        $pendingRequests = RoleRequest::where('status', 'pending')
            ->where('requested_role', 'admin')
            ->count();

        $users = User::orderBy('created_at', 'desc')->get();

        return view('superadmin.dashboard', compact('adminCount', 'userCount', 'pendingRequests', 'users'));
    }

    public function addAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'admin',
            'password' => '', // ✅ explicitly insert empty string
            'status' => 'approved',
        ]);

        return back()->with('success', 'New admin added successfully!');
    }

    public function admins()
    {
        $admins = User::where('role', 'admin')->withCount('activityLogs')->get();
        $requests = RoleRequest::where('requested_role', 'admin')
            ->where('status', 'pending')
            ->with('requester')
            ->get();

        return view('superadmin.admins', compact('admins', 'requests'));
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

        // Create a new user if not found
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

    public function promoteAdmin(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $user->update(['role' => 'admin']);
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Promoted User to Admin',
                'description' => "Promoted {$user->email} to admin",
            ]);
            return back()->with('success', 'User promoted to admin');
        }

        return back()->with('error', 'User not found');
    }

    public function demoteAdmin(User $user)
    {
        $user->update(['role' => 'user']);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Demoted Admin',
            'description' => "Demoted {$user->email} to user",
        ]);
        return back()->with('success', 'Admin demoted to user');
    }

    public function deleteAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return back()->with('error', 'Can only delete admin accounts');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot delete your own account');
        }

        $email = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted Admin Account',
            'description' => "Deleted admin account: {$email}",
        ]);

        return back()->with('success', 'Admin account deleted successfully');
    }

    public function approveRequest(RoleRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        
        if ($user) {
            $user->update(['role' => $request->requested_role]);
        } else {
            $generatedName = explode('@', $request->email)[0];
            $user = User::create([
                'name' => $generatedName,
                'email' => $request->email,
                'role' => $request->requested_role,
                'password' => Hash::make(Str::random(32)),
            ]);
        }

        $request->update(['status' => 'approved']);
        
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Approved Role Request',
            'description' => "Approved {$request->email} as {$request->requested_role}",
        ]);

        return back()->with('success', 'Request approved');
    }

    public function denyRequest(RoleRequest $request)
    {
        $request->update(['status' => 'denied']);
        
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Denied Role Request',
            'description' => "Denied {$request->email} for {$request->requested_role}",
        ]);

        return back()->with('success', 'Request denied');
    }

    public function activityLogs()
    {
        $logs = ActivityLog::whereHas('user', function($q) {
            $q->where('role', 'admin');
        })->with('user')->latest()->paginate(50);

        return view('superadmin.activity-logs', compact('logs'));
    }
        // 📊 Admin: Kelola Laporan Keuangan (CRUD)
    public function financialReport()
    {
    // Ambil top 5 berdasarkan data transaksi semua user
        $incomes = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select('users.name', DB::raw('SUM(CASE WHEN transactions.type = "income" THEN amount ELSE 0 END) as total_income'))
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_income')
        ->get();

        $expenses = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select('users.name', DB::raw('SUM(CASE WHEN transactions.type = "expense" THEN amount ELSE 0 END) as total_expense'))
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('total_expense')
        ->get();

        $savings = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->select(
            'users.name',
            DB::raw('SUM(CASE WHEN transactions.type = "income" THEN amount ELSE 0 END) -
                     SUM(CASE WHEN transactions.type = "expense" THEN amount ELSE 0 END) AS savings')
        )
        ->groupBy('users.id', 'users.name')
        ->orderByDesc('savings')
        ->get();

    return view('admin.financial-report', compact('incomes', 'expenses', 'savings'));
    }

// ➕ Admin dapat hapus atau reset transaksi (opsional)
    public function resetFinancialData()
    {
    DB::table('transactions')->truncate();
    return back()->with('success', 'Semua data keuangan berhasil direset.');
    }
}
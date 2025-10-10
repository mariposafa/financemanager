<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoleRequest;
use App\Models\ActivityLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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

        return view('admin.dashboard', compact('userCount', 'totalIncome', 'totalExpense', 'transactionCount', 'monthlyData'));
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

        return back()->with('error', 'User not found');
    }

    public function approveRequest(RoleRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        
        if ($user) {
            $user->update(['role' => 'user']);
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
        $query = Transaction::with('user');

        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->latest('date')->paginate(50);
        $users = User::where('role', 'user')->get();

        return view('admin.transactions', compact('transactions', 'users'));
    }

    public function activityLogs()
    {
        $logs = ActivityLog::whereHas('user', function($q) {
            $q->where('role', 'user');
        })->with('user')->latest()->paginate(50);

        return view('admin.activity-logs', compact('logs'));
    }

    public function deleteUser(User $user)
    {
        if ($user->role !== 'user') {
            return back()->with('error', 'Can only delete user accounts');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Cannot delete your own account');
        }

        $email = $user->email;
        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted User Account',
            'description' => "Deleted user account: {$email}",
        ]);

        return back()->with('success', 'User account deleted successfully');
    }
}
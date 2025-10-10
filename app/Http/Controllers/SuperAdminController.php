<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoleRequest;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $adminCount = User::where('role', 'admin')->count();
        $userCount = User::where('role', 'user')->count();
        $pendingRequests = RoleRequest::where('status', 'pending')
            ->where('requested_role', 'admin')
            ->count();

        return view('superadmin.dashboard', compact('adminCount', 'userCount', 'pendingRequests'));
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
}
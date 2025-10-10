<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoleRequest;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        
        $superadmins = User::where('role', 'superadmin')->get();
        return view('auth.login', compact('superadmins'));
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Redirect and instruct to request access
            return redirect()->route('login')
                ->with('error', 'Your email is not registered. Please request access from an admin.');
        }

        // Only allow if role is approved
        if (!in_array($user->role, ['user', 'admin', 'superadmin'])) {
            return redirect()->route('login')
                ->with('error', 'Your account is pending approval. Please wait for admin approval.');
        }

        Auth::login($user);

        return $this->redirectByRole($user);
    }

    private function redirectByRole($user)
    {
        return match($user->role) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'user' => redirect()->route('user.dashboard'),
            default => redirect('/login'),
        };
    }

    public function requestRole(Request $request)
    {
        $request->validate([
            'requested_role' => 'required|in:admin,user',
            'email' => 'required|email',
        ]);

        $requestedById = Auth::id();
        if ($requestedById && !User::where('id', $requestedById)->exists()) {
            $requestedById = null;
        }

        RoleRequest::create([
            'email' => $request->email,
            'requested_role' => $request->requested_role,
            'requested_by' => $requestedById,
        ]);

        return back()->with('success', 'Role request submitted successfully');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->update(['is_online' => false]);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return redirect('/login');
    }
}
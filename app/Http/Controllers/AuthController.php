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
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'role' => 'user',
            ]);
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

        RoleRequest::create([
            'email' => $request->email,
            'requested_role' => $request->requested_role,
            'requested_by' => Auth::id(),
        ]);

        return back()->with('success', 'Role request submitted successfully');
    }

    public function logout(Request $request)
    {
        Auth::user()->update(['is_online' => false]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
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

        // 🔍 1. Cek apakah email sudah punya role aktif
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser && in_array($existingUser->role, ['admin', 'user', 'superadmin'])) {
            return back()->with('error', 'Email ini sudah memiliki peran aktif dan tidak dapat mengajukan permintaan lagi.');
        }

        // 🔍 2. Cek apakah email sudah mengirim request dan belum diproses
        $existingRequest = RoleRequest::where('email', $request->email)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'Email ini sudah mengirim permintaan akses dan masih menunggu persetujuan.');
        }

        // 🔐 3. Simpan request baru
        $requestedById = Auth::id();
        RoleRequest::create([
            'email' => $request->email,
            'requested_role' => $request->requested_role,
            'requested_by' => $requestedById,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan akses berhasil dikirim. Silakan tunggu persetujuan admin.');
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
<?php

// ============================================================
// FILE: app/Http/Controllers/AuthController.php
// PURPOSE: Handles Register, Login, and Logout
//          Redirects admin → admin dashboard
//          Redirects user  → user dashboard
// ============================================================

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── REGISTER ─────────────────────────────────────────────

    // Show the registration form (GET /register)
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration form submit (POST /register)
    public function register(Request $request)
    {
        // Validate all input — Laravel auto-sends errors back to the view
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed', // 'confirmed' checks password_confirmation field
        ]);

        // Create user with hashed password — always registered as 'user' role
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        // Log in immediately after registration
        Auth::login($user);

        return redirect()->route('user.dashboard');
    }

    // ── LOGIN ─────────────────────────────────────────────────

    // Show the login form (GET /login)
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login form submit (POST /login)
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt checks credentials and starts the session
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors(['email' => 'Invalid credentials.']);
        }

        $user = Auth::user();

        // Blocked users are rejected even if credentials are correct
        if ($user->is_blocked) {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account has been blocked.']);
        }

        // Redirect based on role
        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }

    // ── LOGOUT ───────────────────────────────────────────────

    // Handle logout (POST /logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();      // destroy session data
        $request->session()->regenerateToken(); // regenerate CSRF token
        return redirect()->route('login');
    }
}
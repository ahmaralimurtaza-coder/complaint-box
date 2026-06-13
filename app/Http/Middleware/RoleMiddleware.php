<?php

// ============================================================
// FILE: app/Http/Middleware/RoleMiddleware.php
// PURPOSE: Protects routes by checking the user's role.
//          Used as middleware alias 'role' in routes/web.php
//
// REGISTER IT in bootstrap/app.php inside withMiddleware():
//   $middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
// ============================================================

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // If not logged in, redirect to login page
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // If logged in but wrong role, show 403 Forbidden
        if (Auth::user()->role !== $role) {
            abort(403, 'Access denied.');
        }

        // User is authenticated and has the correct role — let the request through
        return $next($request);
    }
}
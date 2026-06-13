<?php

// ============================================================
// FILE: routes/web.php
// PURPOSE: All application routes grouped by role.
//          Public → Auth → User (role:user) → Admin (role:admin)
// ============================================================

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── PUBLIC ROUTES (no login required) ────────────────────────
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── USER ROUTES ───────────────────────────────────────────────
// All prefixed /user, require login AND role = 'user'
Route::prefix('user')->middleware(['auth', 'role:user'])->name('user.')->group(function () {

    // Dashboard — summary cards and notifications
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    // Submit a new complaint
    Route::get('/complaints/create', [UserController::class, 'createComplaint'])->name('complaints.create');
    Route::post('/complaints', [UserController::class, 'storeComplaint'])->name('complaints.store');

    // List, view, edit, delete own complaints
    Route::get('/complaints', [UserController::class, 'myComplaints'])->name('complaints');
    Route::get('/complaints/{complaint}', [UserController::class, 'showComplaint'])->name('complaints.show');
    Route::get('/complaints/{complaint}/edit', [UserController::class, 'editComplaint'])->name('complaints.edit');
    Route::put('/complaints/{complaint}', [UserController::class, 'updateComplaint'])->name('complaints.update');
    Route::delete('/complaints/{complaint}', [UserController::class, 'deleteComplaint'])->name('complaints.delete');

    // Notifications
    Route::get('/notifications', [UserController::class, 'notifications'])->name('notifications');

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

// ── ADMIN ROUTES ──────────────────────────────────────────────
// All prefixed /admin, require login AND role = 'admin'
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {

    // Dashboard — system-wide counts
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Manage all complaints — list, view, update status/remark
    Route::get('/complaints', [AdminController::class, 'complaints'])->name('complaints');
    Route::get('/complaints/{complaint}', [AdminController::class, 'showComplaint'])->name('complaints.show');
    Route::put('/complaints/{complaint}', [AdminController::class, 'updateComplaint'])->name('complaints.update');

    // Manage users — list, block/unblock
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/block', [AdminController::class, 'toggleBlock'])->name('users.block');

    // Manage categories — CRUD on one page
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
});
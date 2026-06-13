<?php

// ============================================================
// FILE: database/migrations/2024_01_01_000000_create_all_tables.php
// PURPOSE: Creates all database tables in one migration
// RUN WITH: php artisan migrate
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        // ── USERS TABLE ──────────────────────────────────────
        // Stores both regular users and admins
        // 'role' = 'user' or 'admin'
        // 'is_blocked' = admin can block a user from logging in
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->boolean('is_blocked')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        // ── CATEGORIES TABLE ─────────────────────────────────
        // Admin manages these (e.g. "Academic", "Hostel", "Transport")
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // ── COMPLAINTS TABLE ─────────────────────────────────
        // Main table — each complaint belongs to a user and a category
        // 'status' moves: pending → in_progress → resolved / rejected
        // 'admin_remark' is filled when admin responds
        // 'file_path' stores the optional uploaded file
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'rejected'])->default('pending');
            $table->string('file_path')->nullable();
            $table->text('admin_remark')->nullable();
            $table->timestamps();
        });

        // ── NOTIFICATIONS TABLE ──────────────────────────────
        // Simple alert for user when their complaint status changes
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // ── PASSWORD RESET TOKENS TABLE ──────────────────────
        // Laravel default table for password reset emails
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        // Drop in reverse order to respect foreign key constraints
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
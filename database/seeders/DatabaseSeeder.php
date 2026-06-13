<?php
namespace Database\Seeders;

// ============================================================
// FILE: database/seeders/DatabaseSeeder.php
// PURPOSE: Seeds admin account and default categories
// RUN WITH: php artisan db:seed
// ============================================================

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── CREATE ADMIN ACCOUNT ──────────────────────────────
        // firstOrCreate — agar pehle se exist kare to dobara nahi banata
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // ── SEED DEFAULT CATEGORIES ───────────────────────────
        $categories = [
            'Academic',
            'Hostel',
            'Transport',
            'Library',
            'Fee / Finance',
            'Other',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
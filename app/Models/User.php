<?php

// ============================================================
// FILE: app/Models/User.php
// PURPOSE: Represents the users table. Works for both regular
//          users and admins. Laravel uses this for Auth too.
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ← ADDED: factory support ke liye
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable; // ← ADDED: HasFactory yahan bhi add kiya

    // These fields can be mass-assigned (e.g. User::create([...]))
    protected $fillable = ['name', 'email', 'password', 'role', 'is_blocked'];

    // These fields are hidden when the model is converted to JSON
    protected $hidden = ['password', 'remember_token'];

    // ── HELPER METHODS ───────────────────────────────────────

    // Returns true if this user is an admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Returns count of unread notifications (used in navbar badge)
    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    // ── RELATIONSHIPS ────────────────────────────────────────

    // One user can submit many complaints
    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    // One user can have many notifications (latest first)
    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }
}
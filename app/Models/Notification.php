<?php

// ============================================================
// FILE: app/Models/Notification.php
// PURPOSE: Stores alerts sent to users when their complaint
//          status changes. Admin triggers this automatically.
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'message', 'is_read'];

    // Each notification belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
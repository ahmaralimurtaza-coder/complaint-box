<?php

// ============================================================
// FILE: app/Models/Complaint.php
// PURPOSE: Represents the complaints table.
//          Core model of the entire application.
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title',
        'description', 'status', 'file_path', 'admin_remark',
    ];

    // ── RELATIONSHIPS ────────────────────────────────────────

    // Each complaint belongs to the user who submitted it
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Each complaint belongs to one category (chosen at submission)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ── HELPER ───────────────────────────────────────────────

    // Returns a Bootstrap colour class based on complaint status
    // Used in Blade views: <span class="badge bg-{{ $c->badgeClass() }}">
    public function badgeClass(): string
    {
        return match ($this->status) {
            'pending'     => 'warning',
            'in_progress' => 'info',
            'resolved'    => 'success',
            'rejected'    => 'danger',
            default       => 'secondary',
        };
    }
}
<?php

// ============================================================
// FILE: app/Models/Category.php
// PURPOSE: Represents complaint categories managed by admin
//          e.g. "Academic", "Hostel", "Transport"
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // One category can have many complaints
    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
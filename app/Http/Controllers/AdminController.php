<?php

// ============================================================
// FILE: app/Http/Controllers/AdminController.php
// PURPOSE: All admin actions —
//   view system stats, manage all complaints (filter/search/
//   status update), manage users (block/unblock),
//   manage categories (CRUD)
// ============================================================

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ── DASHBOARD ─────────────────────────────────────────────
    // Shows system-wide complaint counts across ALL users
    public function dashboard()
    {
        $counts = [
            'total'       => Complaint::count(),
            'pending'     => Complaint::where('status', 'pending')->count(),
            'in_progress' => Complaint::where('status', 'in_progress')->count(),
            'resolved'    => Complaint::where('status', 'resolved')->count(),
            'rejected'    => Complaint::where('status', 'rejected')->count(),
        ];

        return view('admin.dashboard', compact('counts'));
    }

    // ── COMPLAINTS ────────────────────────────────────────────

    // List ALL complaints with optional filtering and searching
    public function complaints(Request $request)
    {
        $query = Complaint::with(['user', 'category']); // eager load to avoid N+1

        // Filter by status if selected in the dropdown
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category if selected
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search by complaint title OR the user's name
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%$keyword%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$keyword%"));
            });
        }

        // paginate() + withQueryString() keeps filters active across pages
        $complaints = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.complaints', compact('complaints', 'categories'));
    }

    // Show one complaint in full detail
    public function showComplaint(Complaint $complaint)
    {
        return view('admin.show_complaint', compact('complaint'));
    }

    // Update status and/or remark — sends notification if status changed
    public function updateComplaint(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status'       => 'required|in:pending,in_progress,resolved,rejected',
            'admin_remark' => 'nullable|string',
        ]);

        $oldStatus = $complaint->status;
        $complaint->update($request->only('status', 'admin_remark'));

        // Only notify the user when status actually changes
        if ($oldStatus !== $request->status) {
            Notification::create([
                'user_id' => $complaint->user_id,
                'message' => "Your complaint '{$complaint->title}' status changed to: {$request->status}.",
            ]);
        }

        return back()->with('success', 'Complaint updated!');
    }

    // ── USERS ─────────────────────────────────────────────────

    // List all non-admin users
    public function users()
    {
        $users = User::where('role', 'user')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    // Toggle a user's blocked status (block ↔ unblock)
    public function toggleBlock(User $user)
    {
        abort_if($user->isAdmin(), 403); // prevent blocking admins

        $user->update(['is_blocked' => !$user->is_blocked]);
        $action = $user->is_blocked ? 'blocked' : 'unblocked';

        return back()->with('success', "User has been $action.");
    }

    // ── CATEGORIES ────────────────────────────────────────────

    // List all categories with their complaint count
    public function categories()
    {
        $categories = Category::withCount('complaints')->latest()->paginate(20);
        return view('admin.categories', compact('categories'));
    }

    // Add a new category
    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:categories|max:100']);
        Category::create(['name' => $request->name]);
        return back()->with('success', 'Category added!');
    }

    // Update an existing category name
    public function updateCategory(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:100|unique:categories,name,' . $category->id]);
        $category->update(['name' => $request->name]);
        return back()->with('success', 'Category updated!');
    }

    // Delete a category — only if no complaints are using it
    public function deleteCategory(Category $category)
    {
        if ($category->complaints()->exists()) {
            return back()->withErrors(['name' => 'Cannot delete: complaints exist in this category.']);
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
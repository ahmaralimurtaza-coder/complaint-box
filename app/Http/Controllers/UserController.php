<?php

// ============================================================
// FILE: app/Http/Controllers/UserController.php
// PURPOSE: All actions a regular user can do —
//   dashboard, submit complaint, view/edit/delete complaints,
//   notifications, and profile update
// ============================================================

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // ── DASHBOARD ─────────────────────────────────────────────
    // Shows complaint count cards and latest unread notifications
    public function dashboard()
    {
        $user = Auth::user();

        // Count this user's complaints grouped by status
        $counts = [
            'total'       => $user->complaints()->count(),
            'pending'     => $user->complaints()->where('status', 'pending')->count(),
            'in_progress' => $user->complaints()->where('status', 'in_progress')->count(),
            'resolved'    => $user->complaints()->where('status', 'resolved')->count(),
        ];

        // Get 5 most recent unread notifications for the alert list
        $notifications = $user->notifications()->where('is_read', false)->take(5)->get();

        return view('user.dashboard', compact('counts', 'notifications'));
    }

    // ── SUBMIT COMPLAINT ──────────────────────────────────────

    // Show the submission form (GET)
    public function createComplaint()
    {
        $categories = Category::all(); // For the category dropdown
        return view('user.create_complaint', compact('categories'));
    }

    // Save the new complaint (POST)
    public function storeComplaint(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'attachment'  => 'nullable|file|max:2048', // optional, max 2MB
        ]);

        $filePath = null;

        // If a file was uploaded, store it in storage/app/complaints/
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('complaints');
        }

        // Create complaint — status defaults to 'pending' via the DB column
        Complaint::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'file_path'   => $filePath,
        ]);

        return redirect()->route('user.complaints')->with('success', 'Complaint submitted!');
    }

    // ── MY COMPLAINTS ─────────────────────────────────────────

    // Paginated list of the logged-in user's own complaints
    public function myComplaints()
    {
        $complaints = Auth::user()->complaints()
            ->with('category') // eager load to avoid N+1 queries
            ->latest()
            ->paginate(10);

        return view('user.complaints', compact('complaints'));
    }

    // Show full detail of one complaint (including admin remark)
    public function showComplaint(Complaint $complaint)
    {
        // Prevent user from viewing another user's complaint
        abort_if($complaint->user_id !== Auth::id(), 403);
        return view('user.show_complaint', compact('complaint'));
    }

    // Show edit form — only allowed while complaint is still 'pending'
    public function editComplaint(Complaint $complaint)
    {
        abort_if($complaint->user_id !== Auth::id(), 403);
        abort_if($complaint->status !== 'pending', 403, 'Cannot edit after review has started.');

        $categories = Category::all();
        return view('user.edit_complaint', compact('complaint', 'categories'));
    }

    // Save the edited complaint (PUT)
    public function updateComplaint(Request $request, Complaint $complaint)
    {
        abort_if($complaint->user_id !== Auth::id(), 403);
        abort_if($complaint->status !== 'pending', 403);

        $request->validate([
            'title'       => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
        ]);

        $complaint->update($request->only('title', 'category_id', 'description'));
        return redirect()->route('user.complaints')->with('success', 'Complaint updated!');
    }

    // Delete a pending complaint (DELETE)
    public function deleteComplaint(Complaint $complaint)
    {
        abort_if($complaint->user_id !== Auth::id(), 403);
        abort_if($complaint->status !== 'pending', 403);

        // Delete the attached file from disk if it exists
        if ($complaint->file_path) {
            Storage::delete($complaint->file_path);
        }

        $complaint->delete();
        return redirect()->route('user.complaints')->with('success', 'Complaint deleted.');
    }

    // ── NOTIFICATIONS ─────────────────────────────────────────

    // Mark all unread as read and show all notifications
    public function notifications()
    {
        $user = Auth::user();

        // Mark all unread notifications as read when this page is opened
        $user->notifications()->where('is_read', false)->update(['is_read' => true]);

        $notifications = $user->notifications()->paginate(15);
        return view('user.notifications', compact('notifications'));
    }

    // ── PROFILE ───────────────────────────────────────────────

    // Show the profile edit form
    public function profile()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    // Update name, email, and optionally password (PUT)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $user->update(['name' => $request->name, 'email' => $request->email]);

        // Only change password if user actually typed a new one
        if ($request->filled('new_password')) {
            $user->update(['password' => Hash::make($request->new_password)]);
        }

        return back()->with('success', 'Profile updated!');
    }
}
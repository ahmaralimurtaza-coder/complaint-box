{{-- ============================================================
     FILE: resources/views/user/notifications.blade.php
     PURPOSE: Shows all notifications for the logged-in user.
              All unread ones are marked as read when this page loads
              (handled in UserController::notifications)
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<h4>My Notifications</h4>

<div class="card">
    <ul class="list-group list-group-flush">
        @forelse($notifications as $n)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            {{ $n->message }}
            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
        </li>
        @empty
        <li class="list-group-item text-center text-muted py-3">No notifications yet.</li>
        @endforelse
    </ul>
</div>

{{-- Pagination --}}
<div class="mt-3">{{ $notifications->links() }}</div>

@endsection
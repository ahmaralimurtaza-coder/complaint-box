{{-- ============================================================
     FILE: resources/views/user/dashboard.blade.php
     PURPOSE: User's home page — complaint count cards
              and recent unread notifications
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<h4>My Dashboard</h4>

{{-- ── SUMMARY CARDS ────────────────────────────────────────── --}}
{{-- $counts is passed from UserController::dashboard() --}}
<div class="row g-3 mb-4">
    @foreach([
        ['label' => 'Total',       'key' => 'total',       'color' => 'primary'],
        ['label' => 'Pending',     'key' => 'pending',     'color' => 'warning'],
        ['label' => 'In Progress', 'key' => 'in_progress', 'color' => 'info'],
        ['label' => 'Resolved',    'key' => 'resolved',    'color' => 'success'],
    ] as $card)
    <div class="col-md-3">
        <div class="card text-white bg-{{ $card['color'] }} text-center p-3">
            <div style="font-size:2rem;font-weight:700">{{ $counts[$card['key']] }}</div>
            <div>{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<a href="{{ route('user.complaints.create') }}" class="btn btn-success mb-3">+ Submit New Complaint</a>
<a href="{{ route('user.complaints') }}" class="btn btn-outline-primary mb-3 ms-2">My Complaints</a>
<a href="{{ route('user.profile') }}" class="btn btn-outline-secondary mb-3 ms-2">My Profile</a>

{{-- ── RECENT UNREAD NOTIFICATIONS ─────────────────────────── --}}
@if($notifications->isNotEmpty())
<h5 class="mt-3">Recent Notifications</h5>
<ul class="list-group">
    @foreach($notifications as $n)
    <li class="list-group-item list-group-item-info d-flex justify-content-between">
        <span>{{ $n->message }}</span>
        <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
    </li>
    @endforeach
</ul>
<a href="{{ route('user.notifications') }}" class="btn btn-sm btn-link mt-1">View all notifications →</a>
@endif

@endsection
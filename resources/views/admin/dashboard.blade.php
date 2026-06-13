{{-- ============================================================
     FILE: resources/views/admin/dashboard.blade.php
     PURPOSE: Admin home — shows system-wide complaint counts
              and links to manage complaints, users, categories
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<h4>Admin Dashboard</h4>

{{-- $counts is passed from AdminController::dashboard() --}}
<div class="row g-3 mb-4">
    @foreach([
        ['label' => 'Total',       'key' => 'total',       'color' => 'primary'],
        ['label' => 'Pending',     'key' => 'pending',     'color' => 'warning'],
        ['label' => 'In Progress', 'key' => 'in_progress', 'color' => 'info'],
        ['label' => 'Resolved',    'key' => 'resolved',    'color' => 'success'],
        ['label' => 'Rejected',    'key' => 'rejected',    'color' => 'danger'],
    ] as $card)
    <div class="col-md-2">
        <div class="card text-white bg-{{ $card['color'] }} text-center p-3">
            <div style="font-size:2rem;font-weight:700">{{ $counts[$card['key']] }}</div>
            <div>{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Quick navigation to admin sections --}}
<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.complaints') }}" class="btn btn-primary">All Complaints</a>
    <a href="{{ route('admin.users') }}" class="btn btn-secondary">Manage Users</a>
    <a href="{{ route('admin.categories') }}" class="btn btn-dark">Manage Categories</a>
</div>

@endsection
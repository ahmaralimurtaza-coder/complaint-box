{{-- ============================================================
     FILE: resources/views/admin/complaints.blade.php
     PURPOSE: Shows all complaints from all users.
              Admin can filter by status/category and search by
              complaint title or user name.
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<h4>All Complaints</h4>

{{-- ── FILTER & SEARCH FORM ────────────────────────────────── --}}
{{-- GET method so filters appear in the URL — works with pagination --}}
<form method="GET" class="row g-2 mb-3">

    {{-- Filter by status --}}
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Statuses</option>
            @foreach(['pending','in_progress','resolved','rejected'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_', ' ', $s)) }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Filter by category --}}
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- Search by complaint title or user name --}}
    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search by title or user name..." value="{{ request('search') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

{{-- ── COMPLAINTS TABLE ────────────────────────────────────── --}}
<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th><th>User</th><th>Title</th>
                <th>Category</th><th>Status</th><th>Date</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->user->name }}</td>
                <td>{{ Str::limit($c->title, 40) }}</td>
                <td>{{ $c->category->name }}</td>
                <td><span class="badge bg-{{ $c->badgeClass() }}">{{ ucfirst($c->status) }}</span></td>
                <td>{{ $c->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.complaints.show', $c) }}" class="btn btn-sm btn-info">Manage</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-3">No complaints found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- withQueryString() keeps filter params in pagination links --}}
<div class="mt-3">{{ $complaints->links() }}</div>

@endsection
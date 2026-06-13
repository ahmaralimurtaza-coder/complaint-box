{{-- ============================================================
     FILE: resources/views/admin/show_complaint.blade.php
     PURPOSE: Admin manages a single complaint —
              update status and add a remark/response
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="card p-4">
    <h4>{{ $complaint->title }}</h4>

    <p><strong>Submitted by:</strong> {{ $complaint->user->name }} ({{ $complaint->user->email }})</p>
    <p><strong>Category:</strong> {{ $complaint->category->name }}</p>
    <p><strong>Date:</strong> {{ $complaint->created_at->format('d M Y') }}</p>
    <p>
        <strong>Current Status:</strong>
        <span class="badge bg-{{ $complaint->badgeClass() }}">{{ ucfirst($complaint->status) }}</span>
    </p>

    <hr>

    {{-- Full complaint description --}}
    <p>{{ $complaint->description }}</p>

    {{-- Show attachment link if file was uploaded --}}
    @if($complaint->file_path)
    <p>
        <a href="{{ Storage::url($complaint->file_path) }}" target="_blank">
            📎 View Attachment
        </a>
    </p>
    @endif

    <hr>

    {{-- ── STATUS UPDATE FORM ──────────────────────────────── --}}
    {{-- When status changes, a notification is sent to user automatically --}}
    <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label><strong>Update Status</strong></label>
            <select name="status" class="form-select">
                @foreach(['pending','in_progress','resolved','rejected'] as $s)
                <option value="{{ $s }}" {{ $complaint->status == $s ? 'selected' : '' }}>
                    {{ ucfirst(str_replace('_', ' ', $s)) }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label><strong>Admin Remark / Response</strong></label>
            <textarea name="admin_remark" rows="4" class="form-control"
                      placeholder="Write your response here...">{{ old('admin_remark', $complaint->admin_remark) }}</textarea>
        </div>

        <button class="btn btn-primary">Save Changes</button>
        <a href="{{ route('admin.complaints') }}" class="btn btn-secondary ms-2">← Back</a>
    </form>
</div>

@endsection
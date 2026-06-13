{{-- ============================================================
     FILE: resources/views/user/show_complaint.blade.php
     PURPOSE: Shows full detail of one complaint including
              the admin's response/remark if it has been added
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="card p-4">
    <h4>{{ $complaint->title }}</h4>

    <p><strong>Category:</strong> {{ $complaint->category->name }}</p>
    <p><strong>Submitted:</strong> {{ $complaint->created_at->format('d M Y') }}</p>
    <p>
        <strong>Status:</strong>
        <span class="badge bg-{{ $complaint->badgeClass() }}">{{ ucfirst($complaint->status) }}</span>
    </p>

    <hr>
    <p>{{ $complaint->description }}</p>

    {{-- Show download link if a file was attached during submission --}}
    @if($complaint->file_path)
    <p>
        <a href="{{ Storage::url($complaint->file_path) }}" target="_blank">
            📎 View Attachment
        </a>
    </p>
    @endif

    {{-- Admin remark appears here once admin responds --}}
    @if($complaint->admin_remark)
    <div class="alert alert-info mt-3">
        <strong>Admin Response:</strong><br>
        {{ $complaint->admin_remark }}
    </div>
    @else
    <p class="text-muted mt-3"><em>No admin response yet.</em></p>
    @endif

    <a href="{{ route('user.complaints') }}" class="btn btn-secondary mt-2">← Back to My Complaints</a>
</div>

@endsection
{{-- ============================================================
     FILE: resources/views/user/complaints.blade.php
     PURPOSE: Paginated list of the user's own complaints
              with status badges and edit/delete buttons
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>My Complaints</h4>
    <a href="{{ route('user.complaints.create') }}" class="btn btn-success">+ New Complaint</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $c)
            <tr>
                <td>{{ $c->title }}</td>
                <td>{{ $c->category->name }}</td>

                {{-- badgeClass() returns Bootstrap colour based on status --}}
                <td><span class="badge bg-{{ $c->badgeClass() }}">{{ ucfirst($c->status) }}</span></td>

                <td>{{ $c->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('user.complaints.show', $c) }}" class="btn btn-sm btn-info">View</a>

                    {{-- Edit and Delete only available while still Pending --}}
                    @if($c->status === 'pending')
                    <a href="{{ route('user.complaints.edit', $c) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST" action="{{ route('user.complaints.delete', $c) }}" style="display:inline">
                        @csrf
                        @method('DELETE') {{-- HTML forms only support GET/POST; @method spoofs DELETE --}}
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this complaint?')">
                            Delete
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-3">No complaints submitted yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Laravel pagination links --}}
<div class="mt-3">{{ $complaints->links() }}</div>

@endsection
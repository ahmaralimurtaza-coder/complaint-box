{{-- ============================================================
     FILE: resources/views/admin/users.blade.php
     PURPOSE: Admin user management — view all users,
              block or unblock any user account
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<h4>All Users</h4>

<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Complaints</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->complaints()->count() }}</td>
                <td>
                    {{-- Green = Active, Red = Blocked --}}
                    <span class="badge bg-{{ $u->is_blocked ? 'danger' : 'success' }}">
                        {{ $u->is_blocked ? 'Blocked' : 'Active' }}
                    </span>
                </td>
                <td>
                    {{-- POST request toggles block/unblock --}}
                    <form method="POST" action="{{ route('admin.users.block', $u) }}">
                        @csrf
                        <button class="btn btn-sm btn-{{ $u->is_blocked ? 'success' : 'danger' }}">
                            {{ $u->is_blocked ? 'Unblock' : 'Block' }}
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-3">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination links --}}
<div class="mt-3">{{ $users->links() }}</div>

@endsection
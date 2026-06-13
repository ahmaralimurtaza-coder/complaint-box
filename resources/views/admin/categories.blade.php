{{-- ============================================================
     FILE: resources/views/admin/categories.blade.php
     PURPOSE: Admin category management — add, edit, delete
              categories on one single page
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="row">

    {{-- ── LEFT: ADD NEW CATEGORY ─────────────────────────── --}}
    <div class="col-md-4">
        <div class="card p-3">
            <h5>Add Category</h5>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-2">
                    <input type="text" name="name" class="form-control"
                           placeholder="Category name" required>
                </div>
                <button class="btn btn-success w-100">Add</button>
            </form>
        </div>
    </div>

    {{-- ── RIGHT: EXISTING CATEGORIES LIST ───────────────── --}}
    <div class="col-md-8">
        <h5>Existing Categories</h5>
        <div class="card">
            <ul class="list-group list-group-flush">
                @forelse($categories as $cat)
                <li class="list-group-item d-flex justify-content-between align-items-center">

                    {{-- Inline edit form for each category --}}
                    <form method="POST" action="{{ route('admin.categories.update', $cat) }}"
                          class="d-flex gap-2 flex-grow-1 me-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" class="form-control form-control-sm"
                               value="{{ $cat->name }}" required>
                        <button class="btn btn-sm btn-warning">Update</button>
                    </form>

                    {{-- Delete button — disabled if category has complaints --}}
                    <form method="POST" action="{{ route('admin.categories.delete', $cat) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this category?')"
                                {{ $cat->complaints_count > 0 ? 'disabled' : '' }}
                                title="{{ $cat->complaints_count > 0 ? 'Has complaints, cannot delete' : 'Delete' }}">
                            Delete
                        </button>
                    </form>

                </li>
                @empty
                <li class="list-group-item text-center text-muted">No categories yet.</li>
                @endforelse
            </ul>
        </div>
        <div class="mt-2">{{ $categories->links() }}</div>
    </div>

</div>
@endsection
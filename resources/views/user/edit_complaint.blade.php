{{-- ============================================================
     FILE: resources/views/user/edit_complaint.blade.php
     PURPOSE: Edit form — only shown when complaint is still 'pending'
              Controller blocks access if status has changed
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="card p-4">
    <h4>Edit Complaint</h4>

    {{-- PUT method — HTML forms don't support PUT, so @method('PUT') spoofs it --}}
    <form method="POST" action="{{ route('user.complaints.update', $complaint) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            {{-- old() keeps the previously typed value if validation fails --}}
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $complaint->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ $complaint->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control" required>
                {{ old('description', $complaint->description) }}
            </textarea>
        </div>

        <button class="btn btn-primary">Update Complaint</button>
        <a href="{{ route('user.complaints') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

@endsection
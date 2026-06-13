{{-- ============================================================
     FILE: resources/views/user/create_complaint.blade.php
     PURPOSE: Form to submit a new complaint
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="card p-4">
    <h4>Submit a Complaint</h4>

    {{-- enctype="multipart/form-data" is required for file upload to work --}}
    <form method="POST" action="{{ route('user.complaints.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        {{-- Category dropdown populated by $categories passed from controller --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control" required>{{ old('description') }}</textarea>
        </div>

        {{-- Optional file attachment — max 2MB validated in controller --}}
        <div class="mb-3">
            <label>Attachment <small class="text-muted">(optional, max 2MB)</small></label>
            <input type="file" name="attachment" class="form-control">
        </div>

        <button class="btn btn-primary">Submit Complaint</button>
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

@endsection
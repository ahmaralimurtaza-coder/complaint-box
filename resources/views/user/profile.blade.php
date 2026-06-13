{{-- ============================================================
     FILE: resources/views/user/profile.blade.php
     PURPOSE: Lets user update their name, email, and password.
              Password field is optional — leave blank to keep current.
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="card p-4" style="max-width:500px">
    <h4>My Profile</h4>

    <form method="POST" action="{{ route('user.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}" required>
        </div>

        {{-- Leave blank to keep current password --}}
        <div class="mb-3">
            <label>New Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="new_password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="new_password_confirmation" class="form-control">
        </div>

        <button class="btn btn-primary">Save Changes</button>
    </form>
</div>

@endsection
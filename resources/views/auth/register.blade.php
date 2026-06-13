{{-- ============================================================
     FILE: resources/views/auth/register.blade.php
     PURPOSE: User registration form
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="mb-3">Create Account</h4>

            {{-- POST to AuthController::register --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf {{-- CSRF token — required on all forms to prevent cross-site attacks --}}

                <div class="mb-3">
                    <label>Name</label>
                    {{-- old('name') repopulates field value if validation fails --}}
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    {{-- Must match 'password' field — validated by 'confirmed' rule --}}
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Register</button>
            </form>

            <p class="mt-3 text-center">Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</div>

@endsection
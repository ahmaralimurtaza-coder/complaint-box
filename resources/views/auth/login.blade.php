{{-- ============================================================
     FILE: resources/views/auth/login.blade.php
     PURPOSE: Login form for both users and admins
     ============================================================ --}}
@extends('layouts.app')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="mb-3">Login</h4>

            {{-- POST to AuthController::login --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="mt-3 text-center">New user? <a href="{{ route('register') }}">Register here</a></p>
        </div>
    </div>
</div>

@endsection
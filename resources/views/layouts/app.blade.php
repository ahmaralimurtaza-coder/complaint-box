{{-- ============================================================
     FILE: resources/views/layouts/app.blade.php
     PURPOSE: Master layout — all views extend this.
              Includes Bootstrap 5 navbar, flash messages,
              and @yield('content') where page content goes.
     ============================================================ --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Complaint Box</title>
    {{-- Bootstrap 5 via CDN — no npm needed --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
    </style>
</head>
<body>

{{-- ── NAVBAR ─────────────────────────────────────────────── --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">📬 Complaint Box</a>

        @auth
        <div class="ms-auto d-flex align-items-center gap-3">

            {{-- Notification bell with unread count badge — only for regular users --}}
            @if(!auth()->user()->isAdmin())
            <a href="{{ route('user.notifications') }}" class="text-white text-decoration-none">
                🔔
                @if(auth()->user()->unreadNotificationsCount() > 0)
                    <span class="badge bg-danger">{{ auth()->user()->unreadNotificationsCount() }}</span>
                @endif
            </a>
            @endif

            <span class="text-white">{{ auth()->user()->name }}</span>

            {{-- Logout uses POST form for CSRF protection --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
        @endauth
    </div>
</nav>

{{-- ── FLASH MESSAGES ──────────────────────────────────────── --}}
{{-- These appear after successful actions (session('success')) or validation errors --}}
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

{{-- ── PAGE CONTENT ────────────────────────────────────────── --}}
{{-- Each child view fills this section via @section('content') --}}
<div class="container my-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
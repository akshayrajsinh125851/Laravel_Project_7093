<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    <title>@yield('title', 'Admin') | CodeContest Admin</title>
    <style>
        .sidebar { width: 250px; min-height: 100vh; background: #111827; position: fixed; top: 0; left: 0; }
        .sidebar .brand { color: #fff; font-weight: 700; font-size: 1.25rem; padding: 1.25rem 1.5rem; display: block; text-decoration: none; }
        .sidebar .nav-link { color: #9ca3af; padding: .7rem 1.5rem; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover { color: #fff; background: #1f2937; }
        .sidebar .nav-link.active { color: #fff; background: #1f2937; border-left-color: var(--brand); }
        .sidebar .nav-link i { margin-right: .6rem; }
        .main { margin-left: 250px; }
        .topbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        @media (max-width: 768px) { .sidebar { position: static; width: 100%; min-height: 0; } .main { margin-left: 0; } }
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</a>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a class="nav-link {{ request()->routeIs('admin.contests.*') ? 'active' : '' }}" href="{{ route('admin.contests.index') }}"><i class="bi bi-trophy"></i>Contests</a>
        <a class="nav-link {{ request()->routeIs('admin.problems.*') ? 'active' : '' }}" href="{{ route('admin.problems.index') }}"><i class="bi bi-puzzle"></i>Problems</a>
        <a class="nav-link {{ request()->routeIs('admin.participants.*') ? 'active' : '' }}" href="{{ route('admin.participants.index') }}"><i class="bi bi-people"></i>Participants</a>
        <a class="nav-link {{ request()->routeIs('admin.submissions.*') ? 'active' : '' }}" href="{{ route('admin.submissions.index') }}"><i class="bi bi-code-slash"></i>Submissions</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i>View Website</a>
    </nav>
</aside>

<div class="main">
    <div class="topbar d-flex justify-content-between align-items-center px-4 py-3 mb-4">
        <h5 class="mb-0">@yield('title', 'Admin')</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-right"></i> Logout</button></form>
        </div>
    </div>

    <div class="px-4 pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger"><strong>Please fix the following:</strong>
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

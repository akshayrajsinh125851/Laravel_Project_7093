<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    <title>@yield('title', 'Home') | CodeContest</title>
    <style>
        .hero { background: linear-gradient(135deg, #312e81, #4f46e5 55%, #7c3aed); color: #fff; }
        .stat-box { background: rgba(255,255,255,.12); border-radius: 12px; padding: 1rem; backdrop-filter: blur(4px); }
        .site-footer { background: #111827; color: #9ca3af; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark" style="background:#1e1b4b">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <div class="navbar-nav me-auto">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('contests.*') ? 'active' : '' }}" href="{{ route('contests.index') }}">Contests</a>
                <a class="nav-link {{ request()->routeIs('leaderboard') ? 'active' : '' }}" href="{{ route('leaderboard') }}">Leaderboard</a>
            </div>
            <div class="navbar-nav">
                @auth
                    @if (auth()->user()->is_admin)
                        <a class="btn btn-warning btn-sm me-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Admin Panel</a>
                    @else
                        <a class="btn btn-warning btn-sm me-2" href="{{ route('account.dashboard') }}"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button></form>
                @else
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-warning btn-sm" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('hero')
<main class="container py-4">
    @if (session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if (session('error'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @yield('content')
</main>

<footer class="site-footer py-4 mt-5 text-center small">
    &copy; {{ date('Y') }} CodeContest &middot; Coding Contest Management System
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live countdowns: <span data-countdown="2026-12-01T10:00:00+05:30">
    document.querySelectorAll('[data-countdown]').forEach(el => {
        const target = new Date(el.dataset.countdown).getTime();
        const tick = () => {
            let d = Math.max(0, target - Date.now()) / 1000;
            const days = Math.floor(d / 86400), h = Math.floor(d % 86400 / 3600), m = Math.floor(d % 3600 / 60), s = Math.floor(d % 60);
            el.textContent = `${days}d ${h}h ${m}m ${s}s`;
        };
        tick(); setInterval(tick, 1000);
    });
</script>
</body>
</html>

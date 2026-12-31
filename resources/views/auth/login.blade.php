<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    <title>Admin Login | CodeContest</title>
    <style>body { background: linear-gradient(135deg, #312e81, #4f46e5 55%, #7c3aed); min-height: 100vh; }</style>
</head>
<body class="d-flex align-items-center">
<div class="container"><div class="row justify-content-center"><div class="col-md-5 col-lg-4">
    <div class="text-center text-white mb-3"><h2><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</h2><p class="opacity-75">Sign in to your account</p></div>
    <div class="card shadow-lg"><div class="card-body p-4">
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autofocus required></div>
                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">Password</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" required></div></div>
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
            <button class="btn btn-primary w-100">Sign in</button>
        </form>
        <p class="text-center mt-3 mb-1">New here? <a href="{{ route('register') }}">Create an account</a></p>
        <p class="text-center mb-0"><a href="{{ route('home') }}">&larr; Back to website</a></p>
    </div></div>
    <p class="text-center text-white-50 small mt-3">Demo admin: admin@example.com / admin12345 &nbsp;|&nbsp; Demo participant: aarav@example.com / password123</p>
</div></div></div>
</body>
</html>

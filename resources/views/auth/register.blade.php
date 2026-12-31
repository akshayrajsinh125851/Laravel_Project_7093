<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
    <title>Register | CodeContest</title>
    <style>body { background: linear-gradient(135deg, #312e81, #4f46e5 55%, #7c3aed); min-height: 100vh; }</style>
</head>
<body class="d-flex align-items-center py-4">
<div class="container"><div class="row justify-content-center"><div class="col-md-6 col-lg-5">
    <div class="text-center text-white mb-3"><h2><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</h2><p class="opacity-75">Create your participant account</p></div>
    <div class="card shadow-lg"><div class="card-body p-4">
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            @php $f = fn ($n) => $errors->has($n) ? 'is-invalid' : ''; @endphp
            <div class="mb-3"><label class="form-label">Full name</label>
                <input name="name" value="{{ old('name') }}" class="form-control {{ $f('name') }}" autofocus>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control {{ $f('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">College / Organisation <small class="text-muted">(optional)</small></label>
                <input name="college" value="{{ old('college') }}" class="form-control"></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control {{ $f('password') }}">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 mb-3"><label class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" class="form-control"></div>
            </div>
            <button class="btn btn-primary w-100">Create account</button>
        </form>
        <p class="text-center mt-3 mb-0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
    </div></div>
</div></div></div>
</body>
</html>

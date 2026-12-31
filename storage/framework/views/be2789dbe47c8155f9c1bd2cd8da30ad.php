<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title>Admin Login | CodeContest</title>
    <style>body { background: linear-gradient(135deg, #312e81, #4f46e5 55%, #7c3aed); min-height: 100vh; }</style>
</head>
<body class="d-flex align-items-center">
<div class="container"><div class="row justify-content-center"><div class="col-md-5 col-lg-4">
    <div class="text-center text-white mb-3"><h2><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</h2><p class="opacity-75">Sign in to your account</p></div>
    <div class="card shadow-lg"><div class="card-body p-4">
        <form method="POST" action="<?php echo e(route('login.attempt')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3"><label class="form-label">Email</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" autofocus required></div>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="mb-3"><label class="form-label">Password</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" required></div></div>
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
            <button class="btn btn-primary w-100">Sign in</button>
        </form>
        <p class="text-center mt-3 mb-1">New here? <a href="<?php echo e(route('register')); ?>">Create an account</a></p>
        <p class="text-center mb-0"><a href="<?php echo e(route('home')); ?>">&larr; Back to website</a></p>
    </div></div>
    <p class="text-center text-white-50 small mt-3">Demo admin: admin@example.com / admin12345 &nbsp;|&nbsp; Demo participant: aarav@example.com / password123</p>
</div></div></div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/auth/login.blade.php ENDPATH**/ ?>
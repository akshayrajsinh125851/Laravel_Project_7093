<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title>Register | CodeContest</title>
    <style>body { background: linear-gradient(135deg, #312e81, #4f46e5 55%, #7c3aed); min-height: 100vh; }</style>
</head>
<body class="d-flex align-items-center py-4">
<div class="container"><div class="row justify-content-center"><div class="col-md-6 col-lg-5">
    <div class="text-center text-white mb-3"><h2><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</h2><p class="opacity-75">Create your participant account</p></div>
    <div class="card shadow-lg"><div class="card-body p-4">
        <form method="POST" action="<?php echo e(route('register.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php $f = fn ($n) => $errors->has($n) ? 'is-invalid' : ''; ?>
            <div class="mb-3"><label class="form-label">Full name</label>
                <input name="name" value="<?php echo e(old('name')); ?>" class="form-control <?php echo e($f('name')); ?>" autofocus>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control <?php echo e($f('email')); ?>">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="mb-3"><label class="form-label">College / Organisation <small class="text-muted">(optional)</small></label>
                <input name="college" value="<?php echo e(old('college')); ?>" class="form-control"></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control <?php echo e($f('password')); ?>">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="col-md-6 mb-3"><label class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" class="form-control"></div>
            </div>
            <button class="btn btn-primary w-100">Create account</button>
        </form>
        <p class="text-center mt-3 mb-0">Already registered? <a href="<?php echo e(route('login')); ?>">Sign in</a></p>
    </div></div>
</div></div></div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/auth/register.blade.php ENDPATH**/ ?>
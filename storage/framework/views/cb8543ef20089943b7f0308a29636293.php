<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title><?php echo $__env->yieldContent('title', 'Home'); ?> | CodeContest</title>
    <style>
        .hero { background: linear-gradient(135deg, #312e81, #4f46e5 55%, #7c3aed); color: #fff; }
        .stat-box { background: rgba(255,255,255,.12); border-radius: 12px; padding: 1rem; backdrop-filter: blur(4px); }
        .site-footer { background: #111827; color: #9ca3af; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark" style="background:#1e1b4b">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>"><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <div class="navbar-nav me-auto">
                <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a>
                <a class="nav-link <?php echo e(request()->routeIs('contests.*') ? 'active' : ''); ?>" href="<?php echo e(route('contests.index')); ?>">Contests</a>
                <a class="nav-link <?php echo e(request()->routeIs('leaderboard') ? 'active' : ''); ?>" href="<?php echo e(route('leaderboard')); ?>">Leaderboard</a>
            </div>
            <div class="navbar-nav">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->is_admin): ?>
                        <a class="btn btn-warning btn-sm me-2" href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-speedometer2"></i> Admin Panel</a>
                    <?php else: ?>
                        <a class="btn btn-warning btn-sm me-2" href="<?php echo e(route('account.dashboard')); ?>"><i class="bi bi-person-circle"></i> <?php echo e(auth()->user()->name); ?></a>
                    <?php endif; ?>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?>
                        <button class="btn btn-outline-light btn-sm">Logout</button></form>
                <?php else: ?>
                    <a class="btn btn-outline-light btn-sm me-2" href="<?php echo e(route('login')); ?>">Login</a>
                    <a class="btn btn-warning btn-sm" href="<?php echo e(route('register')); ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php echo $__env->yieldContent('hero'); ?>
<main class="container py-4">
    <?php if(session('success')): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> <?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if(session('error')): ?><div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle"></i> <?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="site-footer py-4 mt-5 text-center small">
    &copy; <?php echo e(date('Y')); ?> CodeContest &middot; Coding Contest Management System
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
<?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/layouts/site.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> | CodeContest Admin</title>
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
    <a class="brand" href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-lightning-charge-fill text-warning"></i> CodeContest</a>
    <nav class="nav flex-column">
        <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a class="nav-link <?php echo e(request()->routeIs('admin.contests.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.contests.index')); ?>"><i class="bi bi-trophy"></i>Contests</a>
        <a class="nav-link <?php echo e(request()->routeIs('admin.problems.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.problems.index')); ?>"><i class="bi bi-puzzle"></i>Problems</a>
        <a class="nav-link <?php echo e(request()->routeIs('admin.participants.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.participants.index')); ?>"><i class="bi bi-people"></i>Participants</a>
        <a class="nav-link <?php echo e(request()->routeIs('admin.submissions.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.submissions.index')); ?>"><i class="bi bi-code-slash"></i>Submissions</a>
        <hr class="border-secondary mx-3">
        <a class="nav-link" href="<?php echo e(route('home')); ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i>View Website</a>
    </nav>
</aside>

<div class="main">
    <div class="topbar d-flex justify-content-between align-items-center px-4 py-3 mb-4">
        <h5 class="mb-0"><?php echo $__env->yieldContent('title', 'Admin'); ?></h5>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted"><i class="bi bi-person-circle"></i> <?php echo e(auth()->user()->name); ?></span>
            <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-right"></i> Logout</button></form>
        </div>
    </div>

    <div class="px-4 pb-5">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger"><strong>Please fix the following:</strong>
                <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
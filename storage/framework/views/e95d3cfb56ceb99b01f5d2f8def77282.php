<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('hero'); ?>
<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold">Code. Compete. <span class="text-warning">Conquer.</span></h1>
                <p class="lead opacity-75">Join online coding contests, solve algorithmic problems and climb the leaderboard.</p>
                <?php if(auth()->guard()->guest()): ?><a href="<?php echo e(route('register')); ?>" class="btn btn-warning btn-lg me-2"><i class="bi bi-person-plus"></i> Register Free</a>
                <a href="<?php echo e(route('contests.index')); ?>" class="btn btn-outline-light btn-lg me-2">Browse Contests</a>
                <?php else: ?><a href="<?php echo e(route('contests.index')); ?>" class="btn btn-warning btn-lg me-2"><i class="bi bi-trophy"></i> Browse Contests</a><?php endif; ?>
                <a href="<?php echo e(route('leaderboard')); ?>" class="btn btn-outline-light btn-lg d-none d-md-inline-block">Leaderboard</a>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="row g-3">
                    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-6"><div class="stat-box text-center"><div class="fs-2 fw-bold"><?php echo e($count); ?></div><div class="small opacity-75"><?php echo e($label); ?></div></div></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if($running->count()): ?>
<h4 class="mb-3"><span class="badge bg-success">LIVE</span> Running now</h4>
<div class="row g-3 mb-5">
    <?php $__currentLoopData = $running; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-4"><?php echo $__env->make('site._contest_card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<h4 class="mb-3">Upcoming contests</h4>
<div class="row g-3 mb-5">
    <?php $__empty_1 = true; $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-4"><?php echo $__env->make('site._contest_card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="text-center small mt-1 text-muted">Starts in <strong data-countdown="<?php echo e($contest->start_time->toIso8601String()); ?>"></strong></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-muted">No upcoming contests right now.</p>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-lg-6">
        <h4 class="mb-3">&#127942; Top coders</h4>
        <div class="card shadow-sm"><ul class="list-group list-group-flush">
            <?php $__empty_1 = true; $__currentLoopData = $top; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><span class="badge bg-dark me-2"><?php echo e($loop->iteration); ?></span><?php echo e($row['participant']->name); ?>

                    <small class="text-muted"><?php echo e($row['participant']->college); ?></small></span>
                <strong><?php echo e($row['score']); ?> pts</strong></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <li class="list-group-item text-muted">No results yet.</li>
            <?php endif; ?>
        </ul></div>
    </div>
    <div class="col-lg-6 mt-4 mt-lg-0">
        <h4 class="mb-3">How it works</h4>
        <div class="card shadow-sm"><div class="card-body">
            <p><i class="bi bi-1-circle-fill text-primary"></i> Pick a contest and read its problems.</p>
            <p><i class="bi bi-2-circle-fill text-primary"></i> Solve them and submit your code.</p>
            <p class="mb-0"><i class="bi bi-3-circle-fill text-primary"></i> Earn points and see your rank on the leaderboard.</p>
        </div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/site/home.blade.php ENDPATH**/ ?>
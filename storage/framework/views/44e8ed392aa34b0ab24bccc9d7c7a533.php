<?php $__env->startSection('title', $contest->title); ?>
<?php $__env->startSection('content'); ?>
<?php $color = ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status]; ?>
<div class="card shadow-sm mb-4"><div class="card-body">
    <span class="badge bg-<?php echo e($color); ?> mb-2"><?php echo e($contest->status); ?></span>
    <h2><?php echo e($contest->title); ?></h2>
    <p class="text-muted"><i class="bi bi-calendar-event"></i> <?php echo e($contest->start_time->format('d M Y, H:i')); ?> &rarr; <?php echo e($contest->end_time->format('d M Y, H:i')); ?>

        &middot; <i class="bi bi-people"></i> <?php echo e($contest->participants_count); ?> participants</p>
    <?php if($contest->status !== 'Ended'): ?>
        <p class="mb-2"><?php echo e($contest->status === 'Upcoming' ? 'Starts in' : 'Ends in'); ?>

            <strong data-countdown="<?php echo e(($contest->status === 'Upcoming' ? $contest->start_time : $contest->end_time)->toIso8601String()); ?>"></strong></p>
    <?php endif; ?>
    <p><?php echo nl2br(e($contest->description)); ?></p>
    <?php if($contest->status !== 'Ended'): ?>
        <?php if(auth()->guard()->guest()): ?>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-primary"><i class="bi bi-person-plus"></i> Register to join</a>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-link">I already have an account</a>
        <?php else: ?>
            <?php if($canJoin && $joined): ?>
                <span class="badge bg-success p-2"><i class="bi bi-check-circle"></i> You are registered</span>
                <?php if($contest->status === 'Upcoming'): ?>
                    <form action="<?php echo e(route('contests.leave', $contest)); ?>" method="POST" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-secondary ms-2">Withdraw</button></form>
                <?php endif; ?>
            <?php elseif($canJoin): ?>
                <form action="<?php echo e(route('contests.join', $contest)); ?>" method="POST"><?php echo csrf_field(); ?>
                    <button class="btn btn-success"><i class="bi bi-flag"></i> Join this contest</button></form>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
</div></div>

<div class="row g-4">
    <div class="col-lg-7">
        <h4>Problems</h4>
        <div class="list-group shadow-sm">
            <?php $__empty_1 = true; $__currentLoopData = $contest->problems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('problems.show', $p)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span><?php echo e($loop->iteration); ?>. <?php echo e($p->title); ?></span>
                <span><span class="badge bg-<?php echo e(['Easy' => 'success', 'Medium' => 'warning', 'Hard' => 'danger'][$p->difficulty]); ?>"><?php echo e($p->difficulty); ?></span>
                    <span class="badge bg-light text-dark border"><?php echo e($p->points); ?> pts</span></span></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="list-group-item text-muted">Problems have not been published yet.</div><?php endif; ?>
        </div>
    </div>
    <div class="col-lg-5">
        <h4>&#127942; Leaderboard</h4>
        <div class="card shadow-sm"><table class="table mb-0 text-center align-middle">
            <thead class="table-dark"><tr><th>#</th><th class="text-start">Name</th><th>Solved</th><th>Score</th></tr></thead>
            <?php $__empty_1 = true; $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo ['&#129351;', '&#129352;', '&#129353;'][$loop->index] ?? $loop->iteration; ?></td>
                <td class="text-start"><?php echo e($row['participant']->name); ?></td><td><?php echo e($row['solved']); ?></td><td><strong><?php echo e($row['score']); ?></strong></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="text-muted py-3">No accepted solutions yet.</td></tr><?php endif; ?>
        </table></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/site/contest.blade.php ENDPATH**/ ?>
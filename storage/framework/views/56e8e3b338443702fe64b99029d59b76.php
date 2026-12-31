<?php $__env->startSection('title', 'My Account'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h3 class="mb-0">Hello, <?php echo e($participant->name); ?> &#128075;</h3><span class="text-muted"><?php echo e($participant->college ?: 'Participant'); ?></span></div>
    <a href="<?php echo e(route('contests.index')); ?>" class="btn btn-primary"><i class="bi bi-trophy"></i> Find contests</a>
</div>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [['Contests joined', $contests->count(), 'bi-flag', 'primary'], ['Problems solved', $solved, 'bi-check2-circle', 'success'], ['Total score', $score, 'bi-star', 'warning']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l, $n, $i, $c]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body d-flex justify-content-between align-items-center">
        <div><div class="text-muted small text-uppercase"><?php echo e($l); ?></div><div class="fs-2 fw-bold"><?php echo e($n); ?></div></div>
        <i class="bi <?php echo e($i); ?> fs-1 text-<?php echo e($c); ?>"></i></div></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="row g-4">
    <div class="col-lg-5"><h5>My contests</h5>
        <div class="list-group shadow-sm">
            <?php $__empty_1 = true; $__currentLoopData = $contests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('contests.show', $c)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <?php echo e($c->title); ?><span class="badge bg-<?php echo e(['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$c->status]); ?>"><?php echo e($c->status); ?></span></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="list-group-item text-muted">You haven't joined any contest yet.</div><?php endif; ?>
        </div></div>
    <div class="col-lg-7"><div class="d-flex justify-content-between"><h5>Recent submissions</h5><a href="<?php echo e(route('account.submissions')); ?>">View all</a></div>
        <div class="card shadow-sm"><table class="table mb-0 align-middle">
            <?php $__empty_1 = true; $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><a href="<?php echo e(route('account.submissions.show', $s)); ?>">#<?php echo e($s->id); ?></a></td><td><?php echo e($s->problem->title); ?></td>
                <td><span class="badge bg-<?php echo e($s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger')); ?>"><?php echo e($s->status); ?></span></td>
                <td class="text-muted small"><?php echo e($s->created_at->diffForHumans()); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td class="text-muted p-3">No submissions yet.</td></tr><?php endif; ?>
        </table></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/account/dashboard.blade.php ENDPATH**/ ?>
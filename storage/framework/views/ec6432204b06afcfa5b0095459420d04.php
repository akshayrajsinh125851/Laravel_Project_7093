<?php $__env->startSection('title', 'Contests'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">All Contests</h3>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
        <input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search contests"></div></div>
    <div class="col-md-3"><select name="status" class="form-select" onchange="this.form.submit()">
        <option value="">All statuses</option>
        <?php $__currentLoopData = ['running', 'upcoming', 'ended']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst($s)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-md-3"><button class="btn btn-primary">Search</button> <a href="<?php echo e(route('contests.index')); ?>" class="btn btn-link">Reset</a></div>
</form>
<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $contests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="col-md-6 col-lg-4"><?php echo $__env->make('site._contest_card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-muted">No contests match your search.</p><?php endif; ?>
</div>
<div class="mt-4"><?php echo e($contests->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/site/contests.blade.php ENDPATH**/ ?>
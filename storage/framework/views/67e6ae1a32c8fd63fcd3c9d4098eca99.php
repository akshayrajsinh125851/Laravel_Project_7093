<?php $__env->startSection('title', 'Contests'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Contests</h3>
    <a href="<?php echo e(route('admin.contests.create')); ?>" class="btn btn-primary">+ New Contest</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6"><input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search by title or description"></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            <?php $__currentLoopData = ['upcoming', 'running', 'ended']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s); ?>" <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e(ucfirst($s)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-outline-secondary">Search</button>
        <a href="<?php echo e(route('admin.contests.index')); ?>" class="btn btn-link">Reset</a></div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-hover align-middle mb-0">
    <thead class="table-dark"><tr><th>#</th><th>Title</th><th>Start</th><th>End</th><th>Status</th><th>Problems</th><th>Participants</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $contests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($contest->id); ?></td>
            <td><a href="<?php echo e(route('admin.contests.show', $contest)); ?>"><?php echo e($contest->title); ?></a></td>
            <td><?php echo e($contest->start_time->format('d M Y, H:i')); ?></td>
            <td><?php echo e($contest->end_time->format('d M Y, H:i')); ?></td>
            <td><span class="badge bg-<?php echo e(['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status]); ?>"><?php echo e($contest->status); ?></span></td>
            <td><?php echo e($contest->problems_count); ?></td>
            <td><?php echo e($contest->participants_count); ?></td>
            <td class="text-end">
                <a href="<?php echo e(route('admin.contests.show', $contest)); ?>" class="btn btn-sm btn-outline-info">View</a>
                <a href="<?php echo e(route('admin.contests.edit', $contest)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="<?php echo e(route('admin.contests.destroy', $contest)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this contest and all its problems?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No contests found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<div class="mt-3"><?php echo e($contests->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/admin/contests/index.blade.php ENDPATH**/ ?>
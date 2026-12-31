<?php $__env->startSection('title', 'Submissions'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Submissions</h3><a href="<?php echo e(route('admin.submissions.create')); ?>" class="btn btn-primary">+ New Submission</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search participant or problem"></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-md-4"><button class="btn btn-outline-secondary">Search</button><a href="<?php echo e(route('admin.submissions.index')); ?>" class="btn btn-link">Reset</a></div>
</form>
<table class="table table-hover bg-white shadow-sm align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Participant</th><th>Problem</th><th>Language</th><th>Status</th><th>Score</th><th>Submitted</th><th class="text-end">Actions</th></tr></thead>
    <?php $__empty_1 = true; $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
        <td><a href="<?php echo e(route('admin.submissions.show', $s)); ?>">#<?php echo e($s->id); ?></a></td>
        <td><?php echo e($s->participant->name); ?></td><td><?php echo e($s->problem->title); ?></td><td><?php echo e($s->language); ?></td>
        <td><span class="badge bg-<?php echo e($s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger')); ?>"><?php echo e($s->status); ?></span></td>
        <td><?php echo e($s->score); ?></td><td><?php echo e($s->created_at->format('d M, H:i')); ?></td>
        <td class="text-end">
            <a href="<?php echo e(route('admin.submissions.show', $s)); ?>" class="btn btn-sm btn-outline-info">View</a>
            <a href="<?php echo e(route('admin.submissions.edit', $s)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
            <form action="<?php echo e(route('admin.submissions.destroy', $s)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this submission?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="8" class="text-center text-muted py-4">No submissions found.</td></tr>
    <?php endif; ?>
</table>
<?php echo e($submissions->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/admin/submissions/index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Participants'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Participants</h3><a href="<?php echo e(route('admin.participants.create')); ?>" class="btn btn-primary">+ Register Participant</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search name, email or college"></div>
    <div class="col-md-4"><button class="btn btn-outline-secondary">Search</button><a href="<?php echo e(route('admin.participants.index')); ?>" class="btn btn-link">Reset</a></div>
</form>
<table class="table table-hover bg-white shadow-sm align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Name</th><th>Email</th><th>College</th><th>Contests</th><th>Submissions</th><th class="text-end">Actions</th></tr></thead>
    <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
        <td><?php echo e($p->id); ?></td><td><a href="<?php echo e(route('admin.participants.show', $p)); ?>"><?php echo e($p->name); ?></a></td>
        <td><?php echo e($p->email); ?></td><td><?php echo e($p->college); ?></td><td><?php echo e($p->contests_count); ?></td><td><?php echo e($p->submissions_count); ?></td>
        <td class="text-end">
            <a href="<?php echo e(route('admin.participants.show', $p)); ?>" class="btn btn-sm btn-outline-info">View</a>
            <a href="<?php echo e(route('admin.participants.edit', $p)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
            <form action="<?php echo e(route('admin.participants.destroy', $p)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this participant?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="7" class="text-center text-muted py-4">No participants found.</td></tr>
    <?php endif; ?>
</table>
<?php echo e($participants->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/admin/participants/index.blade.php ENDPATH**/ ?>
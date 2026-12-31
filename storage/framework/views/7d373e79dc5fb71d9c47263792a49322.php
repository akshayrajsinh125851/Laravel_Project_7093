<?php $__env->startSection('title', $contest->title); ?>
<?php $__env->startSection('content'); ?>
<div class="card shadow-sm mb-4"><div class="card-body">
    <div class="d-flex justify-content-between">
        <div>
            <h3><?php echo e($contest->title); ?>

                <span class="badge bg-<?php echo e(['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status]); ?>"><?php echo e($contest->status); ?></span></h3>
            <p class="text-muted mb-2"><?php echo e($contest->start_time->format('d M Y, H:i')); ?> &rarr; <?php echo e($contest->end_time->format('d M Y, H:i')); ?></p>
        </div>
        <div>
            <a href="<?php echo e(route('admin.contests.edit', $contest)); ?>" class="btn btn-outline-primary">Edit</a>
            <form action="<?php echo e(route('admin.contests.destroy', $contest)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this contest?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-outline-danger">Delete</button></form>
        </div>
    </div>
    <p><?php echo nl2br(e($contest->description)); ?></p>
</div></div>

<div class="row">
<div class="col-lg-7">
    <div class="d-flex justify-content-between mb-2"><h5>Problems (<?php echo e($contest->problems->count()); ?>)</h5>
        <a href="<?php echo e(route('admin.problems.create', ['contest_id' => $contest->id])); ?>" class="btn btn-sm btn-primary">+ Add Problem</a></div>
    <table class="table bg-white shadow-sm">
        <thead><tr><th>Title</th><th>Level</th><th>Points</th></tr></thead>
        <?php $__empty_1 = true; $__currentLoopData = $contest->problems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><a href="<?php echo e(route('admin.problems.show', $p)); ?>"><?php echo e($p->title); ?></a></td><td><?php echo e($p->difficulty); ?></td><td><?php echo e($p->points); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="3" class="text-muted">No problems yet.</td></tr>
        <?php endif; ?>
    </table>

    <h5 class="mt-4">&#127942; Leaderboard</h5>
    <table class="table bg-white shadow-sm text-center">
        <thead><tr><th>Rank</th><th class="text-start">Participant</th><th>Solved</th><th>Score</th></tr></thead>
        <?php $__empty_1 = true; $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($loop->iteration); ?></td><td class="text-start"><?php echo e($row['participant']->name); ?></td><td><?php echo e($row['solved']); ?></td><td><strong><?php echo e($row['score']); ?></strong></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-muted">No accepted submissions yet.</td></tr>
        <?php endif; ?>
    </table>
</div>

<div class="col-lg-5">
    <h5>Registered Participants (<?php echo e($contest->participants->count()); ?>)</h5>
    <ul class="list-group mb-3">
        <?php $__empty_1 = true; $__currentLoopData = $contest->participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="<?php echo e(route('admin.participants.show', $pt)); ?>"><?php echo e($pt->name); ?></a>
                <form action="<?php echo e(route('admin.contests.participants.remove', [$contest, $pt])); ?>" method="POST">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Remove</button></form>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <li class="list-group-item text-muted">Nobody registered yet.</li>
        <?php endif; ?>
    </ul>
    <?php if($availableParticipants->count()): ?>
    <form action="<?php echo e(route('admin.contests.participants.add', $contest)); ?>" method="POST" class="input-group">
        <?php echo csrf_field(); ?>
        <select name="participant_id" class="form-select">
            <?php $__currentLoopData = $availableParticipants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($ap->id); ?>"><?php echo e($ap->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn-success">Register</button>
    </form>
    <?php endif; ?>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/admin/contests/show.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $cards = [
        ['Contests', $stats['contests'], 'bi-trophy', 'primary', 'admin.contests.index'],
        ['Problems', $stats['problems'], 'bi-puzzle', 'success', 'admin.problems.index'],
        ['Participants', $stats['participants'], 'bi-people', 'warning', 'admin.participants.index'],
        ['Submissions', $stats['submissions'], 'bi-code-slash', 'danger', 'admin.submissions.index'],
    ];
?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $count, $icon, $color, $route]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-6 col-xl-3">
        <a href="<?php echo e(route($route)); ?>" class="text-decoration-none">
        <div class="card shadow-sm hover-lift"><div class="card-body d-flex justify-content-between align-items-center">
            <div><div class="text-muted small text-uppercase"><?php echo e($label); ?></div><div class="fs-2 fw-bold text-dark"><?php echo e($count); ?></div></div>
            <div class="rounded-circle bg-<?php echo e($color); ?> bg-opacity-10 text-<?php echo e($color); ?> d-flex align-items-center justify-content-center" style="width:56px;height:56px"><i class="bi <?php echo e($icon); ?> fs-3"></i></div>
        </div></div></a>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="mb-4">
    <a href="<?php echo e(route('admin.contests.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Contest</a>
    <a href="<?php echo e(route('admin.problems.create')); ?>" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> New Problem</a>
    <a href="<?php echo e(route('admin.participants.create')); ?>" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> New Participant</a>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h6 class="mb-3">Submission results</h6>
            <?php if($statusCounts->sum() > 0): ?><canvas id="statusChart" height="220"></canvas>
            <?php else: ?><p class="text-muted">No submissions yet.</p><?php endif; ?>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h6>Recent submissions</h6><a href="<?php echo e(route('admin.submissions.index')); ?>">View all</a></div>
            <table class="table table-sm align-middle mb-0">
                <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><a href="<?php echo e(route('admin.submissions.show', $s)); ?>">#<?php echo e($s->id); ?></a></td><td><?php echo e($s->participant->name); ?></td><td><?php echo e($s->problem->title); ?></td>
                    <td><span class="badge bg-<?php echo e($s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger')); ?>"><?php echo e($s->status); ?></span></td>
                    <td class="text-muted small"><?php echo e($s->created_at->diffForHumans()); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td class="text-muted">Nothing yet.</td></tr><?php endif; ?>
            </table>
        </div></div>
        <div class="row g-3">
            <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body">
                <h6>Upcoming &amp; running contests</h6>
                <ul class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item px-0 d-flex justify-content-between"><a href="<?php echo e(route('admin.contests.show', $c)); ?>"><?php echo e($c->title); ?></a>
                        <span class="badge bg-<?php echo e($c->status === 'Running' ? 'success' : 'primary'); ?>"><?php echo e($c->status); ?></span></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="list-group-item px-0 text-muted">None scheduled.</li><?php endif; ?>
                </ul></div></div></div>
            <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body">
                <h6>&#127942; Top coders</h6>
                <ul class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $top; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item px-0 d-flex justify-content-between"><span><?php echo e($loop->iteration); ?>. <?php echo e($row['participant']->name); ?></span><strong><?php echo e($row['score']); ?></strong></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="list-group-item px-0 text-muted">No accepted solutions yet.</li><?php endif; ?>
                </ul></div></div></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const data = <?php echo json_encode($statusCounts, 15, 512) ?>;
    const el = document.getElementById('statusChart');
    if (el) new Chart(el, {
        type: 'doughnut',
        data: { labels: Object.keys(data), datasets: [{ data: Object.values(data),
            backgroundColor: ['#22c55e', '#ef4444', '#f59e0b', '#6b7280', '#3b82f6'] }] },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
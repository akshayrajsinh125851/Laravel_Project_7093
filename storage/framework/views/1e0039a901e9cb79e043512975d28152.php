<?php $color = ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status]; ?>
<div class="card shadow-sm h-100 hover-lift">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between mb-2">
            <span class="badge bg-<?php echo e($color); ?>"><?php echo e($contest->status); ?></span>
            <small class="text-muted"><i class="bi bi-puzzle"></i> <?php echo e($contest->problems_count); ?> problems</small>
        </div>
        <h5 class="card-title"><a href="<?php echo e(route('contests.show', $contest)); ?>" class="text-decoration-none text-dark stretched-link"><?php echo e($contest->title); ?></a></h5>
        <p class="text-muted small flex-grow-1"><?php echo e(\Illuminate\Support\Str::limit($contest->description, 90)); ?></p>
        <div class="small text-muted"><i class="bi bi-calendar-event"></i> <?php echo e($contest->start_time->format('d M Y, H:i')); ?></div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\coding-contest\resources\views/site/_contest_card.blade.php ENDPATH**/ ?>
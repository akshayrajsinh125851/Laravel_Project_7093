@php $color = ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status]; @endphp
<div class="card shadow-sm h-100 hover-lift">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between mb-2">
            <span class="badge bg-{{ $color }}">{{ $contest->status }}</span>
            <small class="text-muted"><i class="bi bi-puzzle"></i> {{ $contest->problems_count }} problems</small>
        </div>
        <h5 class="card-title"><a href="{{ route('contests.show', $contest) }}" class="text-decoration-none text-dark stretched-link">{{ $contest->title }}</a></h5>
        <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($contest->description, 90) }}</p>
        <div class="small text-muted"><i class="bi bi-calendar-event"></i> {{ $contest->start_time->format('d M Y, H:i') }}</div>
    </div>
</div>

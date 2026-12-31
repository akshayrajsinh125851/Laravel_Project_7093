@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@php
    $cards = [
        ['Contests', $stats['contests'], 'bi-trophy', 'primary', 'admin.contests.index'],
        ['Problems', $stats['problems'], 'bi-puzzle', 'success', 'admin.problems.index'],
        ['Participants', $stats['participants'], 'bi-people', 'warning', 'admin.participants.index'],
        ['Submissions', $stats['submissions'], 'bi-code-slash', 'danger', 'admin.submissions.index'],
    ];
@endphp
<div class="row g-3 mb-4">
    @foreach ($cards as [$label, $count, $icon, $color, $route])
    <div class="col-md-6 col-xl-3">
        <a href="{{ route($route) }}" class="text-decoration-none">
        <div class="card shadow-sm hover-lift"><div class="card-body d-flex justify-content-between align-items-center">
            <div><div class="text-muted small text-uppercase">{{ $label }}</div><div class="fs-2 fw-bold text-dark">{{ $count }}</div></div>
            <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center" style="width:56px;height:56px"><i class="bi {{ $icon }} fs-3"></i></div>
        </div></div></a>
    </div>
    @endforeach
</div>

<div class="mb-4">
    <a href="{{ route('admin.contests.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Contest</a>
    <a href="{{ route('admin.problems.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> New Problem</a>
    <a href="{{ route('admin.participants.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> New Participant</a>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h6 class="mb-3">Submission results</h6>
            @if ($statusCounts->sum() > 0)<canvas id="statusChart" height="220"></canvas>
            @else<p class="text-muted">No submissions yet.</p>@endif
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h6>Recent submissions</h6><a href="{{ route('admin.submissions.index') }}">View all</a></div>
            <table class="table table-sm align-middle mb-0">
                @forelse ($recent as $s)
                <tr><td><a href="{{ route('admin.submissions.show', $s) }}">#{{ $s->id }}</a></td><td>{{ $s->participant->name }}</td><td>{{ $s->problem->title }}</td>
                    <td><span class="badge bg-{{ $s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger') }}">{{ $s->status }}</span></td>
                    <td class="text-muted small">{{ $s->created_at->diffForHumans() }}</td></tr>
                @empty<tr><td class="text-muted">Nothing yet.</td></tr>@endforelse
            </table>
        </div></div>
        <div class="row g-3">
            <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body">
                <h6>Upcoming &amp; running contests</h6>
                <ul class="list-group list-group-flush">
                    @forelse ($upcoming as $c)
                    <li class="list-group-item px-0 d-flex justify-content-between"><a href="{{ route('admin.contests.show', $c) }}">{{ $c->title }}</a>
                        <span class="badge bg-{{ $c->status === 'Running' ? 'success' : 'primary' }}">{{ $c->status }}</span></li>
                    @empty<li class="list-group-item px-0 text-muted">None scheduled.</li>@endforelse
                </ul></div></div></div>
            <div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body">
                <h6>&#127942; Top coders</h6>
                <ul class="list-group list-group-flush">
                    @forelse ($top as $row)
                    <li class="list-group-item px-0 d-flex justify-content-between"><span>{{ $loop->iteration }}. {{ $row['participant']->name }}</span><strong>{{ $row['score'] }}</strong></li>
                    @empty<li class="list-group-item px-0 text-muted">No accepted solutions yet.</li>@endforelse
                </ul></div></div></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const data = @json($statusCounts);
    const el = document.getElementById('statusChart');
    if (el) new Chart(el, {
        type: 'doughnut',
        data: { labels: Object.keys(data), datasets: [{ data: Object.values(data),
            backgroundColor: ['#22c55e', '#ef4444', '#f59e0b', '#6b7280', '#3b82f6'] }] },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush

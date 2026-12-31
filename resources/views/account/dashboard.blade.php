@extends('layouts.site')
@section('title', 'My Account')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h3 class="mb-0">Hello, {{ $participant->name }} &#128075;</h3><span class="text-muted">{{ $participant->college ?: 'Participant' }}</span></div>
    <a href="{{ route('contests.index') }}" class="btn btn-primary"><i class="bi bi-trophy"></i> Find contests</a>
</div>
<div class="row g-3 mb-4">
    @foreach ([['Contests joined', $contests->count(), 'bi-flag', 'primary'], ['Problems solved', $solved, 'bi-check2-circle', 'success'], ['Total score', $score, 'bi-star', 'warning']] as [$l, $n, $i, $c])
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body d-flex justify-content-between align-items-center">
        <div><div class="text-muted small text-uppercase">{{ $l }}</div><div class="fs-2 fw-bold">{{ $n }}</div></div>
        <i class="bi {{ $i }} fs-1 text-{{ $c }}"></i></div></div></div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-5"><h5>My contests</h5>
        <div class="list-group shadow-sm">
            @forelse ($contests as $c)
            <a href="{{ route('contests.show', $c) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                {{ $c->title }}<span class="badge bg-{{ ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$c->status] }}">{{ $c->status }}</span></a>
            @empty<div class="list-group-item text-muted">You haven't joined any contest yet.</div>@endforelse
        </div></div>
    <div class="col-lg-7"><div class="d-flex justify-content-between"><h5>Recent submissions</h5><a href="{{ route('account.submissions') }}">View all</a></div>
        <div class="card shadow-sm"><table class="table mb-0 align-middle">
            @forelse ($submissions as $s)
            <tr><td><a href="{{ route('account.submissions.show', $s) }}">#{{ $s->id }}</a></td><td>{{ $s->problem->title }}</td>
                <td><span class="badge bg-{{ $s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger') }}">{{ $s->status }}</span></td>
                <td class="text-muted small">{{ $s->created_at->diffForHumans() }}</td></tr>
            @empty<tr><td class="text-muted p-3">No submissions yet.</td></tr>@endforelse
        </table></div></div>
</div>
@endsection

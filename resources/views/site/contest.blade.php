@extends('layouts.site')
@section('title', $contest->title)
@section('content')
@php $color = ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status]; @endphp
<div class="card shadow-sm mb-4"><div class="card-body">
    <span class="badge bg-{{ $color }} mb-2">{{ $contest->status }}</span>
    <h2>{{ $contest->title }}</h2>
    <p class="text-muted"><i class="bi bi-calendar-event"></i> {{ $contest->start_time->format('d M Y, H:i') }} &rarr; {{ $contest->end_time->format('d M Y, H:i') }}
        &middot; <i class="bi bi-people"></i> {{ $contest->participants_count }} participants</p>
    @if ($contest->status !== 'Ended')
        <p class="mb-2">{{ $contest->status === 'Upcoming' ? 'Starts in' : 'Ends in' }}
            <strong data-countdown="{{ ($contest->status === 'Upcoming' ? $contest->start_time : $contest->end_time)->toIso8601String() }}"></strong></p>
    @endif
    <p>{!! nl2br(e($contest->description)) !!}</p>
    @if ($contest->status !== 'Ended')
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> Register to join</a>
            <a href="{{ route('login') }}" class="btn btn-link">I already have an account</a>
        @else
            @if ($canJoin && $joined)
                <span class="badge bg-success p-2"><i class="bi bi-check-circle"></i> You are registered</span>
                @if ($contest->status === 'Upcoming')
                    <form action="{{ route('contests.leave', $contest) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-secondary ms-2">Withdraw</button></form>
                @endif
            @elseif ($canJoin)
                <form action="{{ route('contests.join', $contest) }}" method="POST">@csrf
                    <button class="btn btn-success"><i class="bi bi-flag"></i> Join this contest</button></form>
            @endif
        @endguest
    @endif
</div></div>

<div class="row g-4">
    <div class="col-lg-7">
        <h4>Problems</h4>
        <div class="list-group shadow-sm">
            @forelse ($contest->problems as $p)
            <a href="{{ route('problems.show', $p) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span>{{ $loop->iteration }}. {{ $p->title }}</span>
                <span><span class="badge bg-{{ ['Easy' => 'success', 'Medium' => 'warning', 'Hard' => 'danger'][$p->difficulty] }}">{{ $p->difficulty }}</span>
                    <span class="badge bg-light text-dark border">{{ $p->points }} pts</span></span></a>
            @empty<div class="list-group-item text-muted">Problems have not been published yet.</div>@endforelse
        </div>
    </div>
    <div class="col-lg-5">
        <h4>&#127942; Leaderboard</h4>
        <div class="card shadow-sm"><table class="table mb-0 text-center align-middle">
            <thead class="table-dark"><tr><th>#</th><th class="text-start">Name</th><th>Solved</th><th>Score</th></tr></thead>
            @forelse ($leaderboard as $row)
            <tr><td>{!! ['&#129351;', '&#129352;', '&#129353;'][$loop->index] ?? $loop->iteration !!}</td>
                <td class="text-start">{{ $row['participant']->name }}</td><td>{{ $row['solved'] }}</td><td><strong>{{ $row['score'] }}</strong></td></tr>
            @empty<tr><td colspan="4" class="text-muted py-3">No accepted solutions yet.</td></tr>@endforelse
        </table></div>
    </div>
</div>
@endsection

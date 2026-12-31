@extends('layouts.site')
@section('title', 'Home')
@section('hero')
<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold">Code. Compete. <span class="text-warning">Conquer.</span></h1>
                <p class="lead opacity-75">Join online coding contests, solve algorithmic problems and climb the leaderboard.</p>
                @guest<a href="{{ route('register') }}" class="btn btn-warning btn-lg me-2"><i class="bi bi-person-plus"></i> Register Free</a>
                <a href="{{ route('contests.index') }}" class="btn btn-outline-light btn-lg me-2">Browse Contests</a>
                @else<a href="{{ route('contests.index') }}" class="btn btn-warning btn-lg me-2"><i class="bi bi-trophy"></i> Browse Contests</a>@endguest
                <a href="{{ route('leaderboard') }}" class="btn btn-outline-light btn-lg d-none d-md-inline-block">Leaderboard</a>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="row g-3">
                    @foreach ($stats as $label => $count)
                    <div class="col-6"><div class="stat-box text-center"><div class="fs-2 fw-bold">{{ $count }}</div><div class="small opacity-75">{{ $label }}</div></div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
@if ($running->count())
<h4 class="mb-3"><span class="badge bg-success">LIVE</span> Running now</h4>
<div class="row g-3 mb-5">
    @foreach ($running as $contest)
    <div class="col-md-4">@include('site._contest_card')</div>
    @endforeach
</div>
@endif

<h4 class="mb-3">Upcoming contests</h4>
<div class="row g-3 mb-5">
    @forelse ($upcoming as $contest)
    <div class="col-md-4">@include('site._contest_card')
        <div class="text-center small mt-1 text-muted">Starts in <strong data-countdown="{{ $contest->start_time->toIso8601String() }}"></strong></div></div>
    @empty
    <p class="text-muted">No upcoming contests right now.</p>
    @endforelse
</div>

<div class="row">
    <div class="col-lg-6">
        <h4 class="mb-3">&#127942; Top coders</h4>
        <div class="card shadow-sm"><ul class="list-group list-group-flush">
            @forelse ($top as $row)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><span class="badge bg-dark me-2">{{ $loop->iteration }}</span>{{ $row['participant']->name }}
                    <small class="text-muted">{{ $row['participant']->college }}</small></span>
                <strong>{{ $row['score'] }} pts</strong></li>
            @empty
            <li class="list-group-item text-muted">No results yet.</li>
            @endforelse
        </ul></div>
    </div>
    <div class="col-lg-6 mt-4 mt-lg-0">
        <h4 class="mb-3">How it works</h4>
        <div class="card shadow-sm"><div class="card-body">
            <p><i class="bi bi-1-circle-fill text-primary"></i> Pick a contest and read its problems.</p>
            <p><i class="bi bi-2-circle-fill text-primary"></i> Solve them and submit your code.</p>
            <p class="mb-0"><i class="bi bi-3-circle-fill text-primary"></i> Earn points and see your rank on the leaderboard.</p>
        </div></div>
    </div>
</div>
@endsection

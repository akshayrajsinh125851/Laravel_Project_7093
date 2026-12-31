@extends('layouts.site')
@section('title', $problem->title)
@section('content')
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('contests.index') }}">Contests</a></li>
    <li class="breadcrumb-item"><a href="{{ route('contests.show', $problem->contest) }}">{{ $problem->contest->title }}</a></li>
    <li class="breadcrumb-item active">{{ $problem->title }}</li></ol></nav>
<div class="card shadow-sm"><div class="card-body p-4">
    <div class="d-flex justify-content-between align-items-start">
        <h2>{{ $problem->title }}</h2>
        <div><span class="badge bg-{{ ['Easy' => 'success', 'Medium' => 'warning', 'Hard' => 'danger'][$problem->difficulty] }} fs-6">{{ $problem->difficulty }}</span>
            <span class="badge bg-primary fs-6">{{ $problem->points }} pts</span></div>
    </div>
    <hr>
    <h6 class="text-uppercase text-muted">Problem statement</h6>
    <p>{!! nl2br(e($problem->statement)) !!}</p>
    <div class="row">
        <div class="col-md-6"><h6 class="text-uppercase text-muted">Sample input</h6><pre class="bg-light border rounded p-3">{{ $problem->sample_input }}</pre></div>
        <div class="col-md-6"><h6 class="text-uppercase text-muted">Sample output</h6><pre class="bg-light border rounded p-3">{{ $problem->sample_output }}</pre></div>
    </div>
    <hr>
    @guest
        <a href="{{ route('login') }}" class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Login to submit</a>
        <a href="{{ route('register') }}" class="btn btn-link">Create an account</a>
    @else
        @if ($isParticipant)
            @if ($joined)
                <a href="{{ route('problems.submit', $problem) }}" class="btn btn-success"><i class="bi bi-code-slash"></i> Submit solution</a>
            @else
                <a href="{{ route('contests.show', $problem->contest) }}" class="btn btn-outline-primary">Join the contest to submit</a>
            @endif
        @endif
    @endguest
</div></div>
@endsection

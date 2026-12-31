@extends('layouts.site')
@section('title', 'Submission #'.$submission->id)
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4>Submission #{{ $submission->id }}
        <span class="badge bg-{{ $submission->status === 'Accepted' ? 'success' : ($submission->status === 'Pending' ? 'secondary' : 'danger') }}">{{ $submission->status }}</span></h4>
    <p class="text-muted">Problem: <a href="{{ route('problems.show', $submission->problem) }}">{{ $submission->problem->title }}</a> &middot;
        {{ $submission->problem->contest->title }} &middot; {{ $submission->language }} &middot; Score: <strong>{{ $submission->score }}</strong></p>
    @if ($submission->status === 'Pending')<div class="alert alert-info">Your solution is waiting to be reviewed by the organisers.</div>@endif
    <pre class="bg-dark text-light p-3 rounded">{{ $submission->code }}</pre>
    <a href="{{ route('account.submissions') }}" class="btn btn-outline-secondary">&larr; My submissions</a>
</div></div>
@endsection

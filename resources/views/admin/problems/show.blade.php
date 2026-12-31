@extends('layouts.admin')
@section('title', $problem->title)
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between">
        <h3>{{ $problem->title }}</h3>
        <div><span class="badge bg-primary">{{ $problem->points }} pts</span> <span class="badge bg-secondary">{{ $problem->difficulty }}</span></div>
    </div>
    <p class="text-muted">Contest: <a href="{{ route('admin.contests.show', $problem->contest) }}">{{ $problem->contest->title }}</a> &middot; {{ $problem->submissions_count }} submissions</p>
    <h6>Statement</h6><p>{!! nl2br(e($problem->statement)) !!}</p>
    <div class="row">
        <div class="col-md-6"><h6>Sample input</h6><pre class="bg-light p-2">{{ $problem->sample_input }}</pre></div>
        <div class="col-md-6"><h6>Sample output</h6><pre class="bg-light p-2">{{ $problem->sample_output }}</pre></div>
    </div>
    <a href="{{ route('admin.submissions.create', ['problem_id' => $problem->id]) }}" class="btn btn-success">Add Submission</a>
    <a href="{{ route('admin.problems.edit', $problem) }}" class="btn btn-outline-primary">Edit</a>
    <form action="{{ route('admin.problems.destroy', $problem) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this problem?')">
        @csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form>
</div></div>
@endsection

@extends('layouts.admin')
@section('title', 'Submission #'.$submission->id)
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <h4>Submission #{{ $submission->id }}
        <span class="badge bg-{{ $submission->status === 'Accepted' ? 'success' : ($submission->status === 'Pending' ? 'secondary' : 'danger') }}">{{ $submission->status }}</span></h4>
    <p>Participant: <a href="{{ route('admin.participants.show', $submission->participant) }}">{{ $submission->participant->name }}</a> |
       Problem: <a href="{{ route('admin.problems.show', $submission->problem) }}">{{ $submission->problem->title }}</a> |
       Contest: {{ $submission->problem->contest->title }} | Language: {{ $submission->language }} | Score: <strong>{{ $submission->score }}</strong></p>
    <h6>Code</h6><pre class="bg-dark text-light p-3 rounded">{{ $submission->code }}</pre>
    <a href="{{ route('admin.submissions.edit', $submission) }}" class="btn btn-outline-primary">Edit</a>
    <form action="{{ route('admin.submissions.destroy', $submission) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this submission?')">
        @csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form>
</div></div>
@endsection

@extends('layouts.admin')
@section('title', $participant->name)
@section('content')
<div class="card shadow-sm mb-4"><div class="card-body">
    <div class="d-flex justify-content-between"><div><h3>{{ $participant->name }}</h3>
        <p class="text-muted mb-1">{{ $participant->email }} &middot; {{ $participant->college ?: 'No college' }}</p></div>
        <div><a href="{{ route('admin.participants.edit', $participant) }}" class="btn btn-outline-primary">Edit</a>
        <form action="{{ route('admin.participants.destroy', $participant) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this participant?')">
            @csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form></div></div>
    <strong>Contests:</strong>
    @forelse ($participant->contests as $c)<a href="{{ route('admin.contests.show', $c) }}" class="badge bg-info text-decoration-none">{{ $c->title }}</a> @empty <span class="text-muted">none</span> @endforelse
</div></div>
<h5>Submissions</h5>
<table class="table bg-white shadow-sm"><thead><tr><th>#</th><th>Problem</th><th>Language</th><th>Status</th><th>Score</th></tr></thead>
@forelse ($participant->submissions as $s)
    <tr><td><a href="{{ route('admin.submissions.show', $s) }}">#{{ $s->id }}</a></td><td>{{ $s->problem->title }}</td><td>{{ $s->language }}</td><td>{{ $s->status }}</td><td>{{ $s->score }}</td></tr>
@empty <tr><td colspan="5" class="text-muted">No submissions.</td></tr> @endforelse
</table>
@endsection

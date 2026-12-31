@extends('layouts.admin')
@section('title', 'Submissions')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Submissions</h3><a href="{{ route('admin.submissions.create') }}" class="btn btn-primary">+ New Submission</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search participant or problem"></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
        @foreach ($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-4"><button class="btn btn-outline-secondary">Search</button><a href="{{ route('admin.submissions.index') }}" class="btn btn-link">Reset</a></div>
</form>
<table class="table table-hover bg-white shadow-sm align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Participant</th><th>Problem</th><th>Language</th><th>Status</th><th>Score</th><th>Submitted</th><th class="text-end">Actions</th></tr></thead>
    @forelse ($submissions as $s)
    <tr>
        <td><a href="{{ route('admin.submissions.show', $s) }}">#{{ $s->id }}</a></td>
        <td>{{ $s->participant->name }}</td><td>{{ $s->problem->title }}</td><td>{{ $s->language }}</td>
        <td><span class="badge bg-{{ $s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger') }}">{{ $s->status }}</span></td>
        <td>{{ $s->score }}</td><td>{{ $s->created_at->format('d M, H:i') }}</td>
        <td class="text-end">
            <a href="{{ route('admin.submissions.show', $s) }}" class="btn btn-sm btn-outline-info">View</a>
            <a href="{{ route('admin.submissions.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <form action="{{ route('admin.submissions.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this submission?')">
                @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
    </tr>
    @empty
    <tr><td colspan="8" class="text-center text-muted py-4">No submissions found.</td></tr>
    @endforelse
</table>
{{ $submissions->links('pagination::bootstrap-5') }}
@endsection

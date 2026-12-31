@extends('layouts.admin')
@section('title', 'Participants')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Participants</h3><a href="{{ route('admin.participants.create') }}" class="btn btn-primary">+ Register Participant</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, email or college"></div>
    <div class="col-md-4"><button class="btn btn-outline-secondary">Search</button><a href="{{ route('admin.participants.index') }}" class="btn btn-link">Reset</a></div>
</form>
<table class="table table-hover bg-white shadow-sm align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Name</th><th>Email</th><th>College</th><th>Contests</th><th>Submissions</th><th class="text-end">Actions</th></tr></thead>
    @forelse ($participants as $p)
    <tr>
        <td>{{ $p->id }}</td><td><a href="{{ route('admin.participants.show', $p) }}">{{ $p->name }}</a></td>
        <td>{{ $p->email }}</td><td>{{ $p->college }}</td><td>{{ $p->contests_count }}</td><td>{{ $p->submissions_count }}</td>
        <td class="text-end">
            <a href="{{ route('admin.participants.show', $p) }}" class="btn btn-sm btn-outline-info">View</a>
            <a href="{{ route('admin.participants.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <form action="{{ route('admin.participants.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this participant?')">
                @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
    </tr>
    @empty
    <tr><td colspan="7" class="text-center text-muted py-4">No participants found.</td></tr>
    @endforelse
</table>
{{ $participants->links('pagination::bootstrap-5') }}
@endsection

@extends('layouts.admin')
@section('title', 'Contests')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Contests</h3>
    <a href="{{ route('admin.contests.create') }}" class="btn btn-primary">+ New Contest</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by title or description"></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            @foreach (['upcoming', 'running', 'ended'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-outline-secondary">Search</button>
        <a href="{{ route('admin.contests.index') }}" class="btn btn-link">Reset</a></div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-hover align-middle mb-0">
    <thead class="table-dark"><tr><th>#</th><th>Title</th><th>Start</th><th>End</th><th>Status</th><th>Problems</th><th>Participants</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    @forelse ($contests as $contest)
        <tr>
            <td>{{ $contest->id }}</td>
            <td><a href="{{ route('admin.contests.show', $contest) }}">{{ $contest->title }}</a></td>
            <td>{{ $contest->start_time->format('d M Y, H:i') }}</td>
            <td>{{ $contest->end_time->format('d M Y, H:i') }}</td>
            <td><span class="badge bg-{{ ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status] }}">{{ $contest->status }}</span></td>
            <td>{{ $contest->problems_count }}</td>
            <td>{{ $contest->participants_count }}</td>
            <td class="text-end">
                <a href="{{ route('admin.contests.show', $contest) }}" class="btn btn-sm btn-outline-info">View</a>
                <a href="{{ route('admin.contests.edit', $contest) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.contests.destroy', $contest) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this contest and all its problems?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No contests found.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3">{{ $contests->links('pagination::bootstrap-5') }}</div>
@endsection

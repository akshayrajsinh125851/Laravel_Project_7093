@extends('layouts.admin')
@section('title', 'Problems')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Problems</h3><a href="{{ route('admin.problems.create') }}" class="btn btn-primary">+ New Problem</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title or statement"></div>
    <div class="col-md-3"><select name="contest_id" class="form-select"><option value="">All contests</option>
        @foreach ($contests as $c)<option value="{{ $c->id }}" @selected(request('contest_id') == $c->id)>{{ $c->title }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="difficulty" class="form-select"><option value="">Any level</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $d)<option @selected(request('difficulty') === $d)>{{ $d }}</option>@endforeach</select></div>
    <div class="col-md-3"><button class="btn btn-outline-secondary">Search</button><a href="{{ route('admin.problems.index') }}" class="btn btn-link">Reset</a></div>
</form>
<table class="table table-hover bg-white shadow-sm align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Title</th><th>Contest</th><th>Level</th><th>Points</th><th class="text-end">Actions</th></tr></thead>
    @forelse ($problems as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td><a href="{{ route('admin.problems.show', $p) }}">{{ $p->title }}</a></td>
        <td>{{ $p->contest->title }}</td>
        <td><span class="badge bg-{{ ['Easy' => 'success', 'Medium' => 'warning', 'Hard' => 'danger'][$p->difficulty] }}">{{ $p->difficulty }}</span></td>
        <td>{{ $p->points }}</td>
        <td class="text-end">
            <a href="{{ route('admin.problems.show', $p) }}" class="btn btn-sm btn-outline-info">View</a>
            <a href="{{ route('admin.problems.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <form action="{{ route('admin.problems.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this problem?')">
                @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
    </tr>
    @empty
    <tr><td colspan="6" class="text-center text-muted py-4">No problems found.</td></tr>
    @endforelse
</table>
{{ $problems->links('pagination::bootstrap-5') }}
@endsection

@extends('layouts.site')
@section('title', 'My Submissions')
@section('content')
<h3 class="mb-3">My Submissions</h3>
<div class="card shadow-sm"><table class="table table-hover mb-0 align-middle">
    <thead class="table-dark"><tr><th>#</th><th>Problem</th><th>Contest</th><th>Language</th><th>Status</th><th>Score</th><th>When</th></tr></thead>
    @forelse ($submissions as $s)
    <tr><td><a href="{{ route('account.submissions.show', $s) }}">#{{ $s->id }}</a></td><td>{{ $s->problem->title }}</td><td>{{ $s->problem->contest->title }}</td><td>{{ $s->language }}</td>
        <td><span class="badge bg-{{ $s->status === 'Accepted' ? 'success' : ($s->status === 'Pending' ? 'secondary' : 'danger') }}">{{ $s->status }}</span></td>
        <td>{{ $s->score }}</td><td class="text-muted small">{{ $s->created_at->format('d M, H:i') }}</td></tr>
    @empty<tr><td colspan="7" class="text-center text-muted py-4">You haven't submitted anything yet.</td></tr>@endforelse
</table></div>
<div class="mt-3">{{ $submissions->links('pagination::bootstrap-5') }}</div>
@endsection

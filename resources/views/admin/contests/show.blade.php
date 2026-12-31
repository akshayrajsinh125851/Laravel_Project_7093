@extends('layouts.admin')
@section('title', $contest->title)
@section('content')
<div class="card shadow-sm mb-4"><div class="card-body">
    <div class="d-flex justify-content-between">
        <div>
            <h3>{{ $contest->title }}
                <span class="badge bg-{{ ['Running' => 'success', 'Upcoming' => 'primary', 'Ended' => 'secondary'][$contest->status] }}">{{ $contest->status }}</span></h3>
            <p class="text-muted mb-2">{{ $contest->start_time->format('d M Y, H:i') }} &rarr; {{ $contest->end_time->format('d M Y, H:i') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.contests.edit', $contest) }}" class="btn btn-outline-primary">Edit</a>
            <form action="{{ route('admin.contests.destroy', $contest) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this contest?')">
                @csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form>
        </div>
    </div>
    <p>{!! nl2br(e($contest->description)) !!}</p>
</div></div>

<div class="row">
<div class="col-lg-7">
    <div class="d-flex justify-content-between mb-2"><h5>Problems ({{ $contest->problems->count() }})</h5>
        <a href="{{ route('admin.problems.create', ['contest_id' => $contest->id]) }}" class="btn btn-sm btn-primary">+ Add Problem</a></div>
    <table class="table bg-white shadow-sm">
        <thead><tr><th>Title</th><th>Level</th><th>Points</th></tr></thead>
        @forelse ($contest->problems as $p)
            <tr><td><a href="{{ route('admin.problems.show', $p) }}">{{ $p->title }}</a></td><td>{{ $p->difficulty }}</td><td>{{ $p->points }}</td></tr>
        @empty
            <tr><td colspan="3" class="text-muted">No problems yet.</td></tr>
        @endforelse
    </table>

    <h5 class="mt-4">&#127942; Leaderboard</h5>
    <table class="table bg-white shadow-sm text-center">
        <thead><tr><th>Rank</th><th class="text-start">Participant</th><th>Solved</th><th>Score</th></tr></thead>
        @forelse ($leaderboard as $row)
            <tr><td>{{ $loop->iteration }}</td><td class="text-start">{{ $row['participant']->name }}</td><td>{{ $row['solved'] }}</td><td><strong>{{ $row['score'] }}</strong></td></tr>
        @empty
            <tr><td colspan="4" class="text-muted">No accepted submissions yet.</td></tr>
        @endforelse
    </table>
</div>

<div class="col-lg-5">
    <h5>Registered Participants ({{ $contest->participants->count() }})</h5>
    <ul class="list-group mb-3">
        @forelse ($contest->participants as $pt)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.participants.show', $pt) }}">{{ $pt->name }}</a>
                <form action="{{ route('admin.contests.participants.remove', [$contest, $pt]) }}" method="POST">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
            </li>
        @empty
            <li class="list-group-item text-muted">Nobody registered yet.</li>
        @endforelse
    </ul>
    @if ($availableParticipants->count())
    <form action="{{ route('admin.contests.participants.add', $contest) }}" method="POST" class="input-group">
        @csrf
        <select name="participant_id" class="form-select">
            @foreach ($availableParticipants as $ap)<option value="{{ $ap->id }}">{{ $ap->name }}</option>@endforeach
        </select>
        <button class="btn btn-success">Register</button>
    </form>
    @endif
</div>
</div>
@endsection

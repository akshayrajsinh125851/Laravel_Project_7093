@extends('layouts.site')
@section('title', 'Leaderboard')
@section('content')
<h3 class="mb-3">&#127942; Global Leaderboard</h3>
<div class="card shadow-sm"><table class="table table-hover mb-0 align-middle">
    <thead class="table-dark"><tr><th>Rank</th><th>Participant</th><th>College</th><th class="text-center">Solved</th><th class="text-end">Score</th></tr></thead>
    @forelse ($leaderboard as $row)
    <tr><td>{!! ['&#129351;', '&#129352;', '&#129353;'][$loop->index] ?? $loop->iteration !!}</td>
        <td>{{ $row['participant']->name }}</td><td class="text-muted">{{ $row['participant']->college }}</td>
        <td class="text-center">{{ $row['solved'] }}</td><td class="text-end"><strong>{{ $row['score'] }}</strong></td></tr>
    @empty<tr><td colspan="5" class="text-center text-muted py-4">No results yet.</td></tr>@endforelse
</table></div>
@endsection

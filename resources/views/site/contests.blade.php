@extends('layouts.site')
@section('title', 'Contests')
@section('content')
<h3 class="mb-3">All Contests</h3>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search contests"></div></div>
    <div class="col-md-3"><select name="status" class="form-select" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach (['running', 'upcoming', 'ended'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div class="col-md-3"><button class="btn btn-primary">Search</button> <a href="{{ route('contests.index') }}" class="btn btn-link">Reset</a></div>
</form>
<div class="row g-3">
    @forelse ($contests as $contest)<div class="col-md-6 col-lg-4">@include('site._contest_card')</div>
    @empty<p class="text-muted">No contests match your search.</p>@endforelse
</div>
<div class="mt-4">{{ $contests->links('pagination::bootstrap-5') }}</div>
@endsection

@extends('layouts.admin')
@section('title', $problem->exists ? 'Edit Problem' : 'New Problem')
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $problem->exists ? 'Edit Problem' : 'Create Problem' }}</h4>
    <form method="POST" action="{{ $problem->exists ? route('admin.problems.update', $problem) : route('admin.problems.store') }}">
        @csrf @if ($problem->exists) @method('PUT') @endif

        <div class="mb-3"><label class="form-label">Contest</label>
            <select name="contest_id" class="form-select @error('contest_id') is-invalid @enderror">
                <option value="">-- select --</option>
                @foreach ($contests as $c)<option value="{{ $c->id }}" @selected(old('contest_id', $problem->contest_id) == $c->id)>{{ $c->title }}</option>@endforeach
            </select>@error('contest_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

        <div class="mb-3"><label class="form-label">Title</label>
            <input name="title" value="{{ old('title', $problem->title) }}" class="form-control @error('title') is-invalid @enderror">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

        <div class="mb-3"><label class="form-label">Problem statement</label>
            <textarea name="statement" rows="5" class="form-control @error('statement') is-invalid @enderror">{{ old('statement', $problem->statement) }}</textarea>
            @error('statement')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Sample input</label><textarea name="sample_input" rows="3" class="form-control font-monospace">{{ old('sample_input', $problem->sample_input) }}</textarea></div>
            <div class="col-md-6 mb-3"><label class="form-label">Sample output</label><textarea name="sample_output" rows="3" class="form-control font-monospace">{{ old('sample_output', $problem->sample_output) }}</textarea></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Difficulty</label>
                <select name="difficulty" class="form-select">
                    @foreach (['Easy', 'Medium', 'Hard'] as $d)<option @selected(old('difficulty', $problem->difficulty ?? 'Easy') === $d)>{{ $d }}</option>@endforeach
                </select></div>
            <div class="col-md-6 mb-3"><label class="form-label">Points</label>
                <input type="number" name="points" value="{{ old('points', $problem->points ?? 100) }}" class="form-control @error('points') is-invalid @enderror">
                @error('points')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        </div>
        <button class="btn btn-primary">{{ $problem->exists ? 'Update' : 'Create' }}</button>
        <a href="{{ route('admin.problems.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection

@extends('layouts.admin')
@section('title', $submission->exists ? 'Edit Submission' : 'New Submission')
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $submission->exists ? 'Edit Submission #'.$submission->id : 'New Submission' }}</h4>
    <form method="POST" action="{{ $submission->exists ? route('admin.submissions.update', $submission) : route('admin.submissions.store') }}">
        @csrf @if ($submission->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Participant</label>
                <select name="participant_id" class="form-select @error('participant_id') is-invalid @enderror"><option value="">-- select --</option>
                    @foreach ($participants as $p)<option value="{{ $p->id }}" @selected(old('participant_id', $submission->participant_id) == $p->id)>{{ $p->name }}</option>@endforeach</select>
                @error('participant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6 mb-3"><label class="form-label">Problem</label>
                <select name="problem_id" class="form-select @error('problem_id') is-invalid @enderror"><option value="">-- select --</option>
                    @foreach ($problems as $p)<option value="{{ $p->id }}" @selected(old('problem_id', $submission->problem_id) == $p->id)>{{ $p->title }} ({{ $p->contest->title }})</option>@endforeach</select>
                @error('problem_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label">Language</label>
                <select name="language" class="form-select">@foreach ($languages as $l)<option @selected(old('language', $submission->language) === $l)>{{ $l }}</option>@endforeach</select></div>
            <div class="col-md-4 mb-3"><label class="form-label">Status</label>
                <select name="status" class="form-select">@foreach ($statuses as $s)<option @selected(old('status', $submission->status ?? 'Pending') === $s)>{{ $s }}</option>@endforeach</select></div>
            <div class="col-md-4 mb-3"><label class="form-label">Score <small class="text-muted">(auto if Accepted)</small></label>
                <input type="number" name="score" min="0" value="{{ old('score', $submission->score ?? 0) }}" class="form-control"></div>
        </div>
        <div class="mb-3"><label class="form-label">Source code</label>
            <textarea name="code" rows="12" class="form-control font-monospace @error('code') is-invalid @enderror">{{ old('code', $submission->code) }}</textarea>
            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <button class="btn btn-primary">{{ $submission->exists ? 'Update' : 'Submit' }}</button>
        <a href="{{ route('admin.submissions.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection

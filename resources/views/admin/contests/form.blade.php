@extends('layouts.admin')
@section('title', $contest->exists ? 'Edit Contest' : 'New Contest')
@section('content')
<div class="row justify-content-center"><div class="col-md-8"><div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $contest->exists ? 'Edit Contest' : 'Create Contest' }}</h4>
    <form method="POST" action="{{ $contest->exists ? route('admin.contests.update', $contest) : route('admin.contests.store') }}">
        @csrf
        @if ($contest->exists) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ old('title', $contest->title) }}" class="form-control @error('title') is-invalid @enderror">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $contest->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Start time</label>
                <input type="datetime-local" name="start_time" value="{{ old('start_time', $contest->start_time?->format('Y-m-d\TH:i')) }}" class="form-control @error('start_time') is-invalid @enderror">
                @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">End time</label>
                <input type="datetime-local" name="end_time" value="{{ old('end_time', $contest->end_time?->format('Y-m-d\TH:i')) }}" class="form-control @error('end_time') is-invalid @enderror">
                @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <button class="btn btn-primary">{{ $contest->exists ? 'Update' : 'Create' }}</button>
        <a href="{{ route('admin.contests.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection

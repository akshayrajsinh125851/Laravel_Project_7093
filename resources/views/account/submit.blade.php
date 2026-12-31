@extends('layouts.site')
@section('title', 'Submit solution')
@section('content')
<nav><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('contests.show', $problem->contest) }}">{{ $problem->contest->title }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('problems.show', $problem) }}">{{ $problem->title }}</a></li><li class="breadcrumb-item active">Submit</li></ol></nav>
<div class="row g-4">
    <div class="col-lg-5"><div class="card shadow-sm"><div class="card-body">
        <h5>{{ $problem->title }} <span class="badge bg-primary">{{ $problem->points }} pts</span></h5>
        <p>{!! nl2br(e($problem->statement)) !!}</p>
        <h6>Sample input</h6><pre class="bg-light border rounded p-2">{{ $problem->sample_input }}</pre>
        <h6>Sample output</h6><pre class="bg-light border rounded p-2">{{ $problem->sample_output }}</pre>
    </div></div></div>
    <div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('problems.submit.store', $problem) }}">
            @csrf
            <div class="mb-3"><label class="form-label">Language</label>
                <select name="language" class="form-select">@foreach ($languages as $l)<option @selected(old('language') === $l)>{{ $l }}</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">Your code</label>
                <textarea name="code" rows="16" class="form-control font-monospace @error('code') is-invalid @enderror" spellcheck="false" placeholder="Write your solution here...">{{ old('code') }}</textarea>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <button class="btn btn-success"><i class="bi bi-send"></i> Submit</button>
            <a href="{{ route('problems.show', $problem) }}" class="btn btn-link">Cancel</a>
        </form>
    </div></div></div>
</div>
@endsection

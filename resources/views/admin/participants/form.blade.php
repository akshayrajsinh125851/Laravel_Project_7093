@extends('layouts.admin')
@section('title', $participant->exists ? 'Edit Participant' : 'New Participant')
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
    <h4 class="mb-3">{{ $participant->exists ? 'Edit Participant' : 'Register Participant' }}</h4>
    <form method="POST" action="{{ $participant->exists ? route('admin.participants.update', $participant) : route('admin.participants.store') }}">
        @csrf @if ($participant->exists) @method('PUT') @endif
        <div class="mb-3"><label class="form-label">Name</label>
            <input name="name" value="{{ old('name', $participant->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $participant->email) }}" class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label">College</label>
            <input name="college" value="{{ old('college', $participant->college) }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Contests</label>
            @php $selected = old('contests', $participant->exists ? $participant->contests->pluck('id')->all() : []); @endphp
            @foreach ($contests as $c)
                <div class="form-check"><input class="form-check-input" type="checkbox" name="contests[]" value="{{ $c->id }}" id="c{{ $c->id }}" @checked(in_array($c->id, $selected))>
                <label class="form-check-label" for="c{{ $c->id }}">{{ $c->title }}</label></div>
            @endforeach
        </div>
        <button class="btn btn-primary">{{ $participant->exists ? 'Update' : 'Register' }}</button>
        <a href="{{ route('admin.participants.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection

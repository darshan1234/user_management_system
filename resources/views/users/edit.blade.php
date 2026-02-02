@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<h3 class="mb-4" style="color: aliceblue;
">Edit User</h3>

<form method="POST"
      action="{{ route('users.view.update', $user->id) }}"
      class="card p-4">

    @csrf
    @method('PUT')

    {{-- Name --}}
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $user->name) }}"
            class="form-control @error('name') is-invalid @enderror">

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            class="form-control @error('email') is-invalid @enderror">

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="mb-3">
        <label class="form-label">
            Password <small class="text-muted">(leave blank to keep current)</small>
        </label>
        <input
            type="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror">

        @error('password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('users.view.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

</form>

@endsection

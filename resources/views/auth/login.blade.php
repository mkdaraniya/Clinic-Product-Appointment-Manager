@extends('layouts.guest')

@section('content')
@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>

        <input id="email" name="email" type="email"
               value="{{ old('email') }}" required autofocus
               class="form-control">

        @error('email')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>

        <input id="password" name="password" type="password" required
               class="form-control">

        @error('password')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Remember me</label>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('password.request') }}">Forgot your password?</a>

        <button class="btn btn-primary">
            Log in
        </button>
    </div>
</form>
@endsection

@extends('layouts.guest')

@section('content')
<div class="alert alert-secondary mb-3">
    Forgot your password? Enter your email to receive a reset link.
</div>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>

        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
               class="form-control">

        @error('email')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-end mt-3">
        <button class="btn btn-primary">
            Email Password Reset Link
        </button>
    </div>
</form>
@endsection

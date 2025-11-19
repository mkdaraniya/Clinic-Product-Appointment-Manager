@extends('layouts.guest')

@section('content')
<div class="alert alert-info mb-3">
    This is a secure area of the application. Please confirm your password before continuing.
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>

        <input id="password" type="password" name="password" required
               class="form-control">

        @error('password')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-end mt-3">
        <button class="btn btn-primary">
            Confirm
        </button>
    </div>
</form>
@endsection

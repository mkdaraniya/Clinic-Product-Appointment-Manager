@extends('layouts.guest')

@section('content')
<div class="alert alert-info">
    Thanks for signing up! Please verify your email address by clicking on the link we emailed you.
    If you didn't receive the email, we can send another.
</div>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success">
        A new verification link has been sent to your email address.
    </div>
@endif

<div class="d-flex justify-content-between">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary">Resend Verification Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link">Log Out</button>
    </form>
</div>
@endsection

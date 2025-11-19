@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">{{ __('Dashboard') }}</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            {{ __("You're logged in!") }}
        </div>
    </div>

</div>

@endsection

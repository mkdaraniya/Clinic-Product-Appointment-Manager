@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <h2 class="mb-4">{{ __('Dashboard') }}</h2>

        <div class="alert alert-primary d-flex justify-content-between align-items-center">
            <div>
                <strong>Welcome, {{ $user->name }}</strong><br>
            </div>
        </div>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center py-4">
                        <h5 class="text-muted">Total Products</h5>
                        <h2 class="display-6">{{ $totalProducts }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center py-4">
                        <h5 class="text-muted">Total Appointments</h5>
                        <h2 class="display-6">{{ $totalAppointments }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center py-4">
                        <h5 class="text-muted">Upcoming in Next 7 Days</h5>
                        <h2 class="display-6">{{ $upcomingAppointments }}</h2>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

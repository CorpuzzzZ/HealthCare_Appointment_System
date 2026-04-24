@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="container-fluid">

    <!-- Welcome Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">
                        Welcome backs, <span class="text-primary">{{ Auth::user()->first_name }}</span>!
                    </h1>
                    <p class="text-muted fs-5">Here's an overview of your health appointments today.</p>
                </div>
                <a href="{{ route('patient.doctors.index') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-search me-2"></i> Find a Doctor
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Profile Summary -->
        <div class="col-lg-4">
            <div class="card h-100 shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Your Profile</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center text-md-start">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Age</p>
                            <h5 class="fw-semibold">{{ $patient->age ?? 'N/A' }}</h5>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Gender</p>
                            <h5 class="fw-semibold">{{ $patient->gender ?? 'N/A' }}</h5>
                        </div>
                    </div>
                    <hr>
                    <p class="mb-1 text-muted small">Contact Number</p>
                    <p class="fw-medium">{{ $patient->contact_number ?? 'Not provided' }}</p>

                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary w-100 mt-4">
                        <i class="bi bi-pencil-square"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card h-100 shadow border-0">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge-fill me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body d-grid gap-3 pt-4">
                    <a href="{{ route('patient.doctors.index') }}" class="btn btn-primary py-3">
                        <i class="bi bi-search me-2"></i> Find & Book a Doctor
                    </a>
                    <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary py-3">
                        <i class="bi bi-calendar-check me-2"></i> Manage My Appointments
                    </a>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-lg-4">
            <div class="card h-100 shadow border-0">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0"><i class="bi bi-bell-fill me-2"></i>Recent Notifications</h5>
                </div>
                <div class="card-body p-0">
                    @if($notifications->isEmpty())
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-bell-slash fs-1 mb-3"></i>
                            <p class="mb-0">No new notifications at the moment.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($notifications->take(4) as $notif)
                                <div class="list-group-item border-0 py-3 px-4">
                                    <small class="text-muted d-block mb-1">{{ $notif->created_at->diffForHumans() }}</small>
                                    <p class="mb-0 small">{{ $notif->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Upcoming Appointments -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Upcoming Appointments</h4>
                <a href="{{ route('patient.appointments.index') }}" class="text-primary text-decoration-none small fw-medium">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($upcomingAppointments->isEmpty())
                <div class="alert alert-info py-5 text-center">
                    <i class="bi bi-calendar-x fs-1 mb-3 text-muted"></i>
                    <p class="mb-0">You don't have any upcoming appointments.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($upcomingAppointments as $appt)
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="fw-semibold mb-1">
                                                {{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}
                                            </h5>
                                            <p class="text-primary fw-medium mb-0">{{ $appt->appointment_time }}</p>
                                        </div>
                                        <span class="badge bg-success">Confirmed</span>
                                    </div>

                                    <hr class="my-3">

                                    <p class="mb-2">
                                        <strong>Dr. {{ $appt->doctor_name ?? 'Doctor' }}</strong>
                                    </p>
                                    <p class="text-muted small mb-0">
                                        {{ $appt->specialty ?? 'Specialist' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
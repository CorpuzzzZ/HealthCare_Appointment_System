@extends('layouts.app')

@section('title', 'Reschedule Appointment')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <!-- Header -->
            <div class="mb-5">
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left me-2"></i> Back to My Appointments
                </a>
                <h2 class="fw-bold mb-1">Reschedule Appointment</h2>
                <p class="text-muted">Change the date and time for your existing appointment.</p>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-5">

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('patient.appointments.update', $appointment) }}">
                        @csrf
                        @method('PUT')

                        <!-- Doctor (Readonly) -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Doctor</label>
                            <div class="form-control form-control-lg bg-light">
                                Dr. {{ $appointment->doctor->user->first_name ?? '' }} 
                                {{ $appointment->doctor->user->last_name ?? '' }} 
                                — {{ $appointment->doctor->specialty ?? 'N/A' }}
                            </div>
                            <input type="hidden" name="doctor_id" value="{{ $appointment->doctor_id }}">
                        </div>

                        <!-- Date & Time -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">New Appointment Date</label>
                                <input type="date" 
                                       name="appointment_date" 
                                       class="form-control form-control-lg" 
                                       value="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') }}" 
                                       min="{{ date('Y-m-d') }}" 
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">New Appointment Time</label>
                                <input type="time" 
                                       name="appointment_time" 
                                       class="form-control form-control-lg" 
                                       value="{{ $appointment->appointment_time }}" 
                                       required>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1 py-3">
                                <i class="bi bi-calendar-check me-2"></i>
                                Update Appointment
                            </button>
                            
                            <a href="{{ route('patient.appointments.index') }}" 
                               class="btn btn-outline-secondary btn-lg py-3">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Note -->
            <div class="text-center mt-4">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    The doctor will be notified of this rescheduling.
                </small>
            </div>

        </div>
    </div>
</div>
@endsection

{{-- @extends('layouts.app')

@section('title', 'Reschedule Appointment')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <!-- Header -->
            <div class="mb-5">
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left me-2"></i> Back to My Appointments
                </a>
                <h2 class="fw-bold mb-1">Reschedule Appointment</h2>
                <p class="text-muted">Change the date and time for your existing appointment.</p>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-5">

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('patient.appointments.update', $appointment) }}">
                        @csrf
                        @method('PUT')

                        <!-- Doctor (Readonly for better UX) -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Doctor</label>
                            <div class="form-control form-control-lg bg-light">
                                Dr. {{ $appointment->doctor->user->first_name ?? '' }} 
                                {{ $appointment->doctor->user->last_name ?? '' }} 
                                — {{ $appointment->doctor->specialty ?? 'N/A' }}
                            </div>
                            <input type="hidden" name="doctor_id" value="{{ $appointment->doctor_id }}">
                        </div>

                        <!-- Date & Time -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">New Appointment Date</label>
                                <input type="date" 
                                       name="appointment_date" 
                                       class="form-control form-control-lg" 
                                       value="{{ $appointment->appointment_date->format('Y-m-d') }}" 
                                       min="{{ date('Y-m-d') }}" 
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">New Appointment Time</label>
                                <input type="time" 
                                       name="appointment_time" 
                                       class="form-control form-control-lg" 
                                       value="{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}" 
                                       required>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-warning btn-lg flex-grow-1 py-3">
                                <i class="bi bi-calendar-check me-2"></i>
                                Update Appointment
                            </button>
                            
                            <a href="{{ route('patient.appointments.index') }}" 
                               class="btn btn-outline-secondary btn-lg px-5">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Note -->
            <div class="text-center mt-4">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    The doctor will be notified of this rescheduling.
                </small>
            </div>

        </div>
    </div>
</div>
@endsection --}}
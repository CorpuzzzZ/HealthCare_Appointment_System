@extends('layouts.app')

@section('title', 'Book New Appointment')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <!-- Header -->
            <div class="mb-5">
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left me-2"></i> Back to My Appointments
                </a>
                <h2 class="fw-bold mb-1">Book New Appointment</h2>
                <p class="text-muted">Choose a doctor and select a convenient time slot.</p>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-5">

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('patient.appointments.store') }}">
                        @csrf

                        <!-- Doctor Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Select Doctor</label>
                            <select name="doctor_id" class="form-select form-select-lg" required>
                                <option value="">-- Choose a Doctor --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        Dr. {{ $doctor->user->first_name ?? '' }} {{ $doctor->user->last_name ?? '' }} 
                                        — {{ $doctor->specialty }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date & Time -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Appointment Date</label>
                                <input type="date" 
                                       name="appointment_date" 
                                       class="form-control form-control-lg" 
                                       min="{{ date('Y-m-d') }}" 
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Appointment Time</label>
                                <input type="time" 
                                       name="appointment_time" 
                                       class="form-control form-control-lg" 
                                       required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg py-3">
                                <i class="bi bi-calendar-plus me-2"></i>
                                Confirm & Book Appointment
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Helpful Note -->
            <div class="text-center mt-4">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> 
                    You can manage or cancel your appointment later from the "My Appointments" page.
                </small>
            </div>

        </div>
    </div>
</div>
@endsection
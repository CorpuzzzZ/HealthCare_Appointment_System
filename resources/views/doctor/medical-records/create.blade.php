@extends('layouts.app')

@section('title', 'Add Medical Record')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">

            <!-- Header -->
            <div class="mb-5">
                <a href="{{ route('doctor.appointments.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left me-2"></i> Back to Appointments
                </a>
                <h2 class="fw-bold mb-1">
                    <i class="bi bi-file-medical text-primary me-2"></i> Add Medical Record
                </h2>
                <p class="text-muted">Record diagnosis and treatment after the consultation</p>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-5">

                    <!-- Patient & Appointment Info -->
                    <div class="mb-5 p-4 bg-light rounded-3">
                        <div class="row">
                            <div class="col-md-6">
                                <strong class="text-muted small">Patient</strong><br>
                                <span class="fw-semibold fs-5">
                                    {{ $appointment->patient->user->first_name }} {{ $appointment->patient->user->last_name }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong class="text-muted small">Appointment</strong><br>
                                <span class="fw-medium">
                                    {{ $appointment->appointment_date->format('M d, Y') }} 
                                    at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('doctor.medical-records.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                        <!-- Diagnosis -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Diagnosis <span class="text-danger">*</span></label>
                            <textarea name="diagnosis" 
                                      class="form-control form-control-lg @error('diagnosis') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Enter the diagnosis..." 
                                      required>{{ old('diagnosis') }}</textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Treatment -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Treatment / Prescription <span class="text-danger">*</span></label>
                            <textarea name="treatment" 
                                      class="form-control form-control-lg @error('treatment') is-invalid @enderror" 
                                      rows="4" 
                                      placeholder="Enter treatment plan, medications, or recommendations..." 
                                      required>{{ old('treatment') }}</textarea>
                            @error('treatment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Additional Notes -->
                        <div class="mb-5">
                            <label class="form-label fw-semibold">Additional Notes (Optional)</label>
                            <textarea name="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Any additional observations, follow-up instructions, or remarks...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('doctor.appointments.index') }}" 
                               class="btn btn-outline-secondary btn-lg px-4">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-save2 me-2"></i> Save Medical Record
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
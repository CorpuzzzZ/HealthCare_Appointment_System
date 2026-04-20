@extends('layouts.app')

@section('title', 'Medical Records')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-file-medical text-primary me-3"></i> My Medical Records
            </h2>
            <p class="text-muted">Diagnosis and treatment history from your consultations</p>
        </div>

        <a href="{{ route('doctor.appointments.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-calendar-event me-2"></i> Back to Appointments
        </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($records->isEmpty())
        <!-- Empty State -->
        <div class="card shadow border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-medical display-1 text-muted mb-4"></i>
                <h4 class="text-muted mb-3">No medical records yet</h4>
                <p class="text-muted col-lg-6 mx-auto">
                    Medical records will appear here once you complete consultations and add diagnosis & treatment.
                </p>
            </div>
        </div>
    @else
        <!-- Records Table -->
        <div class="card shadow border-0">
            <div class="card-header bg-white py-4">
                <h5 class="mb-0 fw-semibold">All Medical Records</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>Patient</th>
                                <th>Appointment Date</th>
                                <th>Diagnosis</th>
                                <th>Treatment</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $record)
                                <tr>
                                    <td>
                                        <strong>{{ $record->created_at->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">{{ $record->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $record->patient->user->first_name ?? '' }} {{ $record->patient->user->last_name ?? '' }}</strong>
                                    </td>
                                    <td>
                                        {{ $record->appointment ? $record->appointment->appointment_date->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 280px;">
                                            {{ Str::limit($record->diagnosis, 85) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 220px;">
                                            {{ Str::limit($record->treatment, 65) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
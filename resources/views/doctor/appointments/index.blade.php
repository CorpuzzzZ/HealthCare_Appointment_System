@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-calendar-event text-primary me-3"></i> My Appointments
            </h2>
            <p class="text-muted">Manage all your scheduled consultations</p>
        </div>
    </div>

    @if($appointments->isEmpty())
        <!-- Empty State -->
        <div class="card shadow border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted mb-4"></i>
                <h4 class="text-muted mb-3">No appointments yet</h4>
                <p class="text-muted col-lg-6 mx-auto">
                    You don't have any scheduled appointments at the moment.
                </p>
            </div>
        </div>
    @else
        <!-- Appointments Table -->
        <div class="card shadow border-0">
            <div class="card-header bg-white py-4">
                <h5 class="mb-0 fw-semibold">Upcoming & Past Appointments</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appointment)
                            <tr>
                                <td class="fw-medium">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                </td>
                                <td>
                                    <span class="fw-medium">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                    </span>
                                </td>
                                <td>
                                    {{ $appointment->patient->user->first_name ?? '' }} 
                                    {{ $appointment->patient->user->last_name ?? '' }}
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($appointment->status == 'booked' || $appointment->status == 'Booked') bg-success 
                                        @elseif($appointment->status == 'rescheduled' || $appointment->status == 'Rescheduled') bg-warning 
                                        @elseif($appointment->status == 'cancelled' || $appointment->status == 'Cancelled') bg-danger 
                                        @else bg-secondary @endif">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i> View Details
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
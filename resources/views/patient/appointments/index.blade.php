@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-calendar-check text-primary me-3"></i> My Appointments
            </h2>
            <p class="text-muted">Manage your upcoming and past appointments</p>
        </div>

        <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-2"></i> Book New Appointment
        </a>
    </div>

    <!-- Session Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($appointments->isEmpty())
        <!-- Empty State -->
        <div class="card shadow border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted mb-4"></i>
                <h4 class="text-muted">No appointments yet</h4>
                <p class="text-muted col-lg-5 mx-auto">
                    You haven't booked any appointments. Start by finding a doctor and scheduling your first visit.
                </p>
                <a href="{{ route('patient.doctors.index') }}" class="btn btn-primary mt-3">
                    Find a Doctor Now
                </a>
            </div>
        </div>
    @else
        <!-- Appointments Table -->
        <div class="card shadow border-0">
            <div class="card-header bg-white py-4">
                <h5 class="mb-0 fw-semibold">All Appointments</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Doctor</th>
                                <th>Specialty</th>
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
                                    Dr. {{ $appointment->doctor->user->first_name ?? '' }} 
                                    {{ $appointment->doctor->user->last_name ?? '' }}
                                </td>
                                <td>
                                    <span class="text-muted">{{ $appointment->doctor->specialty ?? 'N/A' }}</span>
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
                                    @if($appointment->status != 'cancelled' && $appointment->status != 'Cancelled')
                                        <a href="{{ route('patient.appointments.edit', $appointment) }}" 
                                           class="btn btn-sm btn-outline-primary me-2">
                                            <i class="bi bi-pencil"></i> Reschedule
                                        </a>
                                        <form action="{{ route('patient.appointments.destroy', $appointment) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                                <i class="bi bi-x-lg"></i> Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">No actions available</span>
                                    @endif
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
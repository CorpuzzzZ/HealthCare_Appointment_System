@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-graph-up me-3"></i> Reports & Analytics
            </h2>
            <p class="text-muted">Overview of appointment statistics and history</p>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body py-3">
            <form method="GET" class="d-flex align-items-center gap-3">
                <strong class="text-muted me-2">Showing for:</strong>
                <select name="period" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="daily"   {{ request('period') === 'daily' ? 'selected' : '' }}>Today</option>
                    <option value="weekly"  {{ request('period') === 'weekly' ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="monthly" {{ request('period') === 'monthly' || !request('period') ? 'selected' : '' }}>Last 30 Days</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Total Appointments</p>
                            <h2 class="mb-0 fw-bold">{{ $totalAppointments }}</h2>
                        </div>
                        <i class="bi bi-calendar-check fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-success text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Completed</p>
                            <h2 class="mb-0 fw-bold">{{ $completed }}</h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-warning text-dark">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Pending</p>
                            <h2 class="mb-0 fw-bold">{{ $pending }}</h2>
                        </div>
                        <i class="bi bi-clock fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-danger text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Cancelled</p>
                            <h2 class="mb-0 fw-bold">{{ $cancelled }}</h2>
                        </div>
                        <i class="bi bi-x-circle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Doctor-Specific Stats -->
    @if($isDoctor && $doctorStats)
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-semibold mb-3">Patients Served</h5>
                        <h3 class="text-primary mb-0">{{ $doctorStats['total_patients'] ?? 0 }}</h3>
                        <small class="text-muted">Unique patients this period</small>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Appointment History Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">Appointment History</h5>
            @if($monthlyStats ?? false)
                <small class="text-muted">Monthly Overview Available</small>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            @if(!$isDoctor)
                                <th>Doctor</th>
                            @else
                                <th>Patient</th>
                            @endif
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                            <tr>
                                <td class="fw-medium">
                                    {{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}
                                </td>
                                <td>
                                    <span class="fw-medium">
                                        {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                                    </span>
                                </td>
                                @if(!$isDoctor)
                                    <td>Dr. {{ $appt->doctor_name ?? 'N/A' }}</td>
                                @else
                                    <td>{{ $appt->patient_name ?? 'N/A' }}</td>
                                @endif
                                <td>
                                    <span class="badge 
                                        {{ $appt->status === 'completed' ? 'bg-success' : 
                                           ($appt->status === 'cancelled' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst($appt->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    No appointments found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

{{-- @extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-graph-up me-3 text-primary"></i> Reports & Analytics
            </h2>
            <p class="text-muted">Overview of appointment statistics and history</p>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body py-3">
            <form method="GET" class="d-flex align-items-center gap-3">
                <strong class="text-muted me-2">Showing for:</strong>
                <select name="period" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="daily"   {{ request('period') === 'daily' ? 'selected' : '' }}>Today</option>
                    <option value="weekly"  {{ request('period') === 'weekly' ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="monthly" {{ request('period') === 'monthly' || !request('period') ? 'selected' : '' }}>Last 30 Days</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Total Appointments</p>
                            <h2 class="mb-0 fw-bold">{{ $totalAppointments }}</h2>
                        </div>
                        <i class="bi bi-calendar-check fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-success text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Completed</p>
                            <h2 class="mb-0 fw-bold">{{ $completed }}</h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-warning text-dark">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Pending</p>
                            <h2 class="mb-0 fw-bold">{{ $pending }}</h2>
                        </div>
                        <i class="bi bi-clock fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 bg-danger text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 opacity-75 small">Cancelled</p>
                            <h2 class="mb-0 fw-bold">{{ $cancelled }}</h2>
                        </div>
                        <i class="bi bi-x-circle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Doctor-Specific Stats -->
    @if($isDoctor && $doctorStats)
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-semibold mb-3">Patients Served</h5>
                        <h3 class="text-primary mb-0">{{ $doctorStats['total_patients'] ?? 0 }}</h3>
                        <small class="text-muted">Unique patients this period</small>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Appointment History Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-4">
            <h5 class="mb-0 fw-semibold">Appointment History</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            @if(!$isDoctor)
                                <th>Doctor</th>
                            @else
                                <th>Patient</th>
                            @endif
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appt)
                            <tr>
                                <td class="fw-medium">
                                    {{ $appt->appointment_date->format('M d, Y') }}
                                </td>
                                <td>
                                    <span class="fw-medium">
                                        {{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}
                                    </span>
                                </td>
                                @if(!$isDoctor)
                                    <td>
                                        Dr. {{ $appt->doctor->user->first_name ?? '' }} 
                                        {{ $appt->doctor->user->last_name ?? '' }}
                                    </td>
                                @else
                                    <td>
                                        {{ $appt->patient->user->first_name ?? '' }} 
                                        {{ $appt->patient->user->last_name ?? '' }}
                                    </td>
                                @endif
                                <td>
                                    <span class="badge 
                                        {{ $appt->status === 'Completed' ? 'bg-success' : 
                                           ($appt->status === 'Cancelled' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ $appt->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    No appointments found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection --}}
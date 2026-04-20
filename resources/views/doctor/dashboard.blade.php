@extends('layouts.app')

@section('title', 'Doctor Dashboard')

@section('content')
<div class="container-fluid">

    <!-- Welcome Header -->
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="h3 fw-bold mb-2">
                Good day, Dr. <span class="text-primary">{{ Auth::user()->first_name }}</span>!
            </h1>
            <p class="text-muted fs-5">Here's your schedule overview for today.</p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Today's Appointments -->
        <div class="col-lg-7">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-primary text-white py-4">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-calendar-event me-2"></i> Today's Appointments
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($todaysAppointments->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 mb-3"></i>
                            <p class="mb-0">No appointments scheduled for today.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($todaysAppointments as $appt)
                                <div class="list-group-item d-flex justify-content-between align-items-center py-4 px-4">
                                    <div>
                                        <div class="fw-bold fs-5">{{ $appt->appointment_time }}</div>
                                        <div class="mt-1">
                                            <strong>{{ $appt->patient_name ?? 'Unknown Patient' }}</strong>
                                        </div>
                                    </div>
                                    <span class="badge bg-success px-3 py-2">
                                        {{ ucfirst($appt->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- My Availability -->
        <div class="col-lg-5">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-info text-white py-4">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-clock-history me-2"></i> My Availability (Next 7 Days)
                    </h5>
                </div>
                <div class="card-body">
                    @if($availabilities->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar3 fs-1 mb-3"></i>
                            <p class="mb-0">No availability slots set yet.</p>
                            <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-sm btn-outline-primary mt-3">
                                Set Availability Now →
                            </a>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($availabilities as $slot)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <strong>{{ \Carbon\Carbon::parse($slot->available_date)->format('M d, Y') }}</strong>
                                    </div>
                                    <div class="text-end text-muted">
                                        {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} 
                                        — 
                                        {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Medical Records & Notifications -->
    <div class="row mt-5 g-4">

        <!-- Recent Medical Records -->
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-semibold">Recent Medical Records</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentMedicalRecords->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-file-medical fs-1 mb-3"></i>
                            <p class="mb-0">No recent medical records found.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Patient</th>
                                        <th>Diagnosis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentMedicalRecords as $record)
                                    <tr>
                                        <td class="fw-medium">{{ $record->created_at->format('M d, Y') }}</td>
                                        <td>
                                            {{ $record->patient->user->first_name ?? '' }} 
                                            {{ $record->patient->user->last_name ?? '' }}
                                        </td>
                                        <td class="text-muted">{{ Str::limit($record->diagnosis, 50) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-lg-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-semibold">Recent Notifications</h5>
                </div>
                <div class="card-body p-0">
                    @if($notifications->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell-slash fs-1 mb-3"></i>
                            <p class="mb-0">No recent notifications.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($notifications->take(6) as $notif)
                                <div class="list-group-item py-3 px-4">
                                    <p class="mb-2 small">{{ $notif->message }}</p>
                                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

{{-- @extends('layouts.app')

@section('title', 'Doctor Dashboard')

@section('content')
<div class="container-fluid">

    <!-- Welcome Header -->
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="h3 fw-bold mb-2">
                Good day, Dr. <span class="text-primary">{{ Auth::user()->first_name }}</span>!
            </h1>
            <p class="text-muted fs-5">Here's your schedule overview for today.</p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Today's Appointments -->
        <div class="col-lg-7">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-primary text-white py-4">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-calendar-event me-2"></i> Today's Appointments
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($todaysAppointments->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 mb-3"></i>
                            <p class="mb-0">No appointments scheduled for today.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($todaysAppointments as $appt)
                                <div class="list-group-item d-flex justify-content-between align-items-center py-4 px-4">
                                    <div>
                                        <div class="fw-bold fs-5">{{ $appt->appointment_time }}</div>
                                        <div class="mt-1">
                                            <strong>{{ $appt->patient->user->first_name ?? '' }} {{ $appt->patient->user->last_name ?? '' }}</strong>
                                        </div>
                                    </div>
                                    <span class="badge bg-success px-3 py-2">
                                        {{ ucfirst($appt->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- My Availability -->
        <div class="col-lg-5">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-info text-white py-4">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-clock-history me-2"></i> My Availability (Next 7 Days)
                    </h5>
                </div>
                <div class="card-body">
                    @if($availabilities->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar3 fs-1 mb-3"></i>
                            <p class="mb-0">No availability slots set yet.</p>
                            <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-sm btn-outline-primary mt-3">
                                Set Availability Now →
                            </a>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($availabilities as $slot)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <strong>{{ \Carbon\Carbon::parse($slot->available_date)->format('M d, Y') }}</strong>
                                    </div>
                                    <div class="text-end text-muted">
                                        {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} 
                                        — 
                                        {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Medical Records & Notifications -->
    <div class="row mt-5 g-4">

        <!-- Recent Medical Records -->
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-semibold">Recent Medical Records</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentMedicalRecords->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-file-medical fs-1 mb-3"></i>
                            <p class="mb-0">No recent medical records found.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Patient</th>
                                        <th>Diagnosis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentMedicalRecords as $record)
                                    <tr>
                                        <td class="fw-medium">{{ $record->created_at->format('M d, Y') }}</td>
                                        <td>{{ $record->patient->user->first_name ?? '' }} {{ $record->patient->user->last_name ?? '' }}</td>
                                        <td class="text-muted">{{ Str::limit($record->diagnosis, 50) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-lg-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white py-4">
                    <h5 class="mb-0 fw-semibold">Recent Notifications</h5>
                </div>
                <div class="card-body p-0">
                    @if($notifications->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell-slash fs-1 mb-3"></i>
                            <p class="mb-0">No recent notifications.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($notifications->take(6) as $notif)
                                <div class="list-group-item py-3 px-4">
                                    <p class="mb-2 small">{{ $notif->message }}</p>
                                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>
@endsection --}}
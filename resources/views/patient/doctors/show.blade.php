@extends('layouts.app')

@section('title', 'Doctor Profile')

@section('content')
<div class="container-fluid">

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('patient.doctors.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Back to All Doctors
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Doctor Header Card -->
            <div class="card shadow border-0 mb-5">
                <div class="card-body p-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">
                                Dr. {{ $doctor->user->first_name }} {{ $doctor->user->last_name }}
                            </h2>
                            <h5 class="text-primary fw-semibold mb-4">{{ $doctor->specialty }}</h5>

                            <div class="row g-4 text-muted">
                                <div class="col-sm-6">
                                    <i class="bi bi-hospital me-2"></i>
                                    <strong>Clinic:</strong> {{ $doctor->clinic->clinic_name ?? 'Not assigned' }}
                                </div>
                                <div class="col-sm-6">
                                    <i class="bi bi-telephone me-2"></i>
                                    <strong>Contact:</strong> {{ $doctor->contact_number ?? 'N/A' }}
                                </div>
                            </div>
                        </div>

                        @if($doctor->qualification || $doctor->experience)
                            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                                @if($doctor->qualification)
                                    <p class="mb-1"><strong>Qualification:</strong><br>{{ $doctor->qualification }}</p>
                                @endif
                                @if($doctor->experience)
                                    <p class="mb-0"><strong>Experience:</strong> {{ $doctor->experience }} years</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Available Time Slots -->
            <div class="card shadow border-0">
                <div class="card-header bg-white py-4 border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-calendar3 me-2 text-primary"></i>
                        Available Time Slots
                    </h5>
                </div>

                <div class="card-body p-4">
                    @if($doctor->availabilities->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">No available slots right now</h5>
                            <p class="text-muted">Please check back later or contact the clinic directly.</p>
                        </div>
                    @else
                        @php $groupedSlots = $doctor->availabilities->groupBy('available_date'); @endphp

                        @foreach($groupedSlots as $date => $slots)
                            <div class="mb-5">
                                <h6 class="border-bottom pb-2 mb-4 text-primary fw-semibold">
                                    {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                                </h6>

                                <div class="row g-3">
                                    @foreach($slots as $slot)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card h-100 border hover-shadow transition">
                                                <div class="card-body text-center py-4">
                                                    <div class="mb-3">
                                                        <span class="fs-4 fw-bold">
                                                            {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}
                                                        </span>
                                                        <span class="text-muted mx-2">—</span>
                                                        <span class="fs-4 fw-bold">
                                                            {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                                        </span>
                                                    </div>

                                                    <a href="{{ route('patient.appointments.create') }}?doctor_id={{ $doctor->id }}&date={{ $date }}&start_time={{ $slot->start_time }}" 
                                                       class="btn btn-primary w-100">
                                                        Book This Slot
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
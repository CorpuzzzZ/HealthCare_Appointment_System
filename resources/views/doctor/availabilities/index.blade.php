@extends('layouts.app')

@section('title', 'My Availability')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-clock-history text-primary me-3"></i> My Availability Schedule
            </h2>
            <p class="text-muted">Manage your available time slots for appointments</p>
        </div>

        <a href="{{ route('doctor.availabilities.create') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-2"></i> Add New Slot
        </a>
    </div>

    <!-- Session Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow border-0">
        <div class="card-body p-0">
            @if ($availabilities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Time Slot</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($availabilities as $availability)
                                <tr>
                                    <td class="fw-medium">
                                        {{ \Carbon\Carbon::parse($availability->available_date)->format('M d, Y') }}
                                    </td>
                                    <td>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($availability->start_time)->format('h:i A') }}
                                        </span>
                                        <span class="text-muted mx-2">—</span>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($availability->end_time)->format('h:i A') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('doctor.availabilities.edit', $availability) }}" 
                                           class="btn btn-sm btn-outline-warning me-2">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('doctor.availabilities.destroy', $availability) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to delete this availability slot?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted mb-4"></i>
                    <h5 class="text-muted mb-3">No availability slots yet</h5>
                    <p class="text-muted col-lg-6 mx-auto">
                        You haven't added any available time slots. Doctors need to set their availability so patients can book appointments.
                    </p>
                    <a href="{{ route('doctor.availabilities.create') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i> Add Your First Availability Slot
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
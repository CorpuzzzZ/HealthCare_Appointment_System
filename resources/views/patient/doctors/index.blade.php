@extends('layouts.app')

@section('title', 'Find Doctors')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-search text-primary me-2"></i> Find Doctors
            </h2>
            <p class="text-muted mb-0">Search and filter doctors by name or specialty</p>
        </div>
        
        <a href="{{ route('patient.doctors.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-clockwise"></i> Clear Filters
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('patient.doctors.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label text-muted small">Doctor Name</label>
                        <input type="text" 
                               name="search" 
                               class="form-control form-control-lg" 
                               placeholder="Search by doctor name..." 
                               value="{{ request('search') }}">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Specialty</label>
                        <select name="specialty" class="form-select form-select-lg">
                            <option value="">All Specialties</option>
                            @foreach($specialties as $spec)
                                <option value="{{ $spec }}" {{ request('specialty') == $spec ? 'selected' : '' }}>
                                    {{ $spec }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-search me-2"></i> Search Doctors
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div class="row g-4">
        @forelse($doctors as $doctor)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title fw-bold mb-1">
                                    Dr. {{ $doctor->user->first_name ?? '' }} {{ $doctor->user->last_name ?? '' }}
                                </h5>
                                <p class="text-primary fw-semibold mb-0">{{ $doctor->specialty }}</p>
                            </div>
                            @if($doctor->clinic)
                                <span class="badge bg-light text-dark">
                                    {{ $doctor->clinic->clinic_name }}
                                </span>
                            @endif
                        </div>

                        <div class="mb-4">
                            <p class="mb-1 text-muted small">
                                <i class="bi bi-geo-alt-fill me-1"></i>
                                {{ $doctor->clinic->address ?? 'No address available' }}
                            </p>
                        </div>

                        <a href="{{ route('patient.doctors.show', $doctor) }}" 
                           class="btn btn-primary w-100 py-3">
                            <i class="bi bi-person-lines-fill me-2"></i> 
                            View Profile & Availability
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="bi bi-emoji-frown fs-1 mb-3 text-muted"></i>
                    <h5>No doctors found</h5>
                    <p class="mb-0">Try adjusting your search or filter criteria.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($doctors->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $doctors->appends(request()->query())->links() }}
        </div>
    @endif

</div>
@endsection
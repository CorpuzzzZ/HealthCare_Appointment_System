@extends('layouts.app')

@section('title', 'Edit Availability Slot')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">

            <!-- Header -->
            <div class="mb-5">
                <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left me-2"></i> Back to My Availability
                </a>
                <h2 class="fw-bold mb-1">Edit Availability Slot</h2>
                <p class="text-muted">Update the date and time for this availability slot.</p>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-5">

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('doctor.availabilities.update', $availability) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Date -->
                        <div class="mb-4">
                            <label for="available_date" class="form-label fw-semibold">Date</label>
                            <input type="date" 
                                   name="available_date" 
                                   id="available_date"
                                   class="form-control form-control-lg @error('available_date') is-invalid @enderror"
                                   value="{{ old('available_date', $availability->available_date->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}" 
                                   required>
                            @error('available_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Time Range -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="start_time" class="form-label fw-semibold">Start Time</label>
                                <input type="time" 
                                       name="start_time" 
                                       id="start_time"
                                       class="form-control form-control-lg @error('start_time') is-invalid @enderror"
                                       value="{{ old('start_time', \Carbon\Carbon::parse($availability->start_time)->format('H:i')) }}" 
                                       required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_time" class="form-label fw-semibold">End Time</label>
                                <input type="time" 
                                       name="end_time" 
                                       id="end_time"
                                       class="form-control form-control-lg @error('end_time') is-invalid @enderror"
                                       value="{{ old('end_time', \Carbon\Carbon::parse($availability->end_time)->format('H:i')) }}" 
                                       required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 mt-5">
                            <a href="{{ route('doctor.availabilities.index') }}" 
                               class="btn btn-outline-secondary btn-lg flex-grow-1">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="bi bi-save2 me-2"></i> Update Availability Slot
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

{{-- @extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Edit Availability Slot</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('doctor.availabilities.update', $availability) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="available_date" class="form-label">Date</label>
                            <input type="date" 
                                   name="available_date" 
                                   id="available_date"
                                   class="form-control @error('available_date') is-invalid @enderror"
                                   value="{{ old('available_date', $availability->available_date->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}" required>
                            @error('available_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" 
                                           name="start_time" 
                                           id="start_time"
                                           class="form-control @error('start_time') is-invalid @enderror"
                                           value="{{ old('start_time', \Carbon\Carbon::parse($availability->start_time)->format('H:i')) }}" required>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" 
                                           name="end_time" 
                                           id="end_time"
                                           class="form-control @error('end_time') is-invalid @enderror"
                                           value="{{ old('end_time', \Carbon\Carbon::parse($availability->end_time)->format('H:i')) }}" required>
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-secondary me-md-2">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Update Availability Slot
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
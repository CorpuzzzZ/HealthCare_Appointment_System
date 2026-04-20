@extends('layouts.app')

@section('title', 'Add New Availability Slot')

@section('content')
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">

            <!-- Header -->
            <div class="mb-5">
                <a href="{{ route('doctor.availabilities.index') }}" class="btn btn-outline-secondary mb-3">
                    <i class="bi bi-arrow-left me-2"></i> Back to My Availability
                </a>
                <h2 class="fw-bold mb-1">Add New Availability Slot</h2>
                <p class="text-muted">Set a time when patients can book an appointment with you.</p>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-5">

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('doctor.availabilities.store') }}" method="POST">
                        @csrf

                        <!-- Date -->
                        <div class="mb-4">
                            <label for="available_date" class="form-label fw-semibold">Date</label>
                            <input type="date" 
                                   name="available_date" 
                                   id="available_date"
                                   class="form-control form-control-lg @error('available_date') is-invalid @enderror"
                                   value="{{ old('available_date') }}"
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
                                       value="{{ old('start_time') }}" 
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
                                       value="{{ old('end_time') }}" 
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
                                <i class="bi bi-save2 me-2"></i> Save Availability Slot
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
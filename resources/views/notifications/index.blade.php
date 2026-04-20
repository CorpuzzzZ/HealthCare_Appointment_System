@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1 fs-1 text-primary">
                <i class="bi bi-bell-fill text-primary me-3"></i> Notifications
            </h2>
            <p class="text-muted">Stay updated with your appointments and reminders</p>
        </div>
        
        @if($notifications->total() > 0)
            <span class="badge bg-primary fs-6 px-3 py-2">
                {{ $notifications->total() }} Total
            </span>
        @endif
    </div>

    @if($notifications->isEmpty())
        <!-- Empty State -->
        <div class="card shadow border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-bell-slash display-1 text-muted mb-4"></i>
                <h4 class="text-muted mb-3">No notifications yet</h4>
                <p class="text-muted col-lg-6 mx-auto">
                    You will receive important updates about your appointments, reminders, and confirmations here.
                </p>
            </div>
        </div>
    @else
        <!-- Notifications List -->
        <div class="card shadow border-0">
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($notifications as $notification)
                        <li class="list-group-item d-flex justify-content-between align-items-start py-4 px-4 border-bottom">
                            <div class="d-flex">
                                <!-- Icon -->
                                <div class="me-4 mt-1">
                                    @if($notification->type === 'appointment')
                                        <i class="bi bi-calendar-check fs-3 text-primary"></i>
                                    @elseif($notification->type === 'reminder')
                                        <i class="bi bi-alarm fs-3 text-warning"></i>
                                    @else
                                        <i class="bi bi-info-circle fs-3 text-info"></i>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="fw-semibold text-dark">
                                            {{ ucfirst($notification->type) }}
                                        </span>
                                        <span class="badge {{ $notification->status === 'pending' ? 'bg-warning' : 'bg-success' }}">
                                            {{ ucfirst($notification->status) }}
                                        </span>
                                    </div>
                                    
                                    <p class="mb-2 text-dark">{{ $notification->message }}</p>
                                    
                                    <small class="text-muted">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>

                            <!-- Mark as Read Button (Optional - can be added later) -->
                            @if($notification->status === 'pending')
                                <button class="btn btn-sm btn-outline-secondary ms-3 align-self-center">
                                    Mark as Read
                                </button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection
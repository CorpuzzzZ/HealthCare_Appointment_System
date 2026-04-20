<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>HealthLee - @yield('title', 'Healthcare Appointment System')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-blue: #0d6efd;
        }

        .sidebar {
            background: linear-gradient(180deg, #1a2535 0%, #0f1826 100%);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            width: 260px;
        }

        .sidebar .nav-link {
            color: #a8b5c8;
            padding: 14px 24px;
            border-radius: 8px;
            margin: 6px 12px;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--primary-blue);
            color: white;
            transform: translateX(6px);
        }

        .sidebar .nav-link i {
            width: 26px;
            font-size: 1.15rem;
        }

        .brand-logo {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .main-content {
            margin-left: 260px;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .top-navbar {
            background: white;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid #e9ecef;
        }

        .user-badge {
            font-size: 0.85rem;
            padding: 6px 14px;
            border-radius: 50px;
        }

        /* Better spacing for logout */
        .logout-section {
            margin-top: auto;
            padding: 20px 16px 24px;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-light">

    <div class="d-flex">

        <!-- ==================== SIDEBAR ==================== -->
        <div class="sidebar text-white vh-100 position-fixed overflow-auto shadow d-flex flex-column">
            <div class="p-4">

                <!-- Branding -->
                <a href="{{ route('dashboard') }}" class="d-block text-decoration-none mb-5">
                    <h4 class="brand-logo text-white mb-0">
                        <i class="bi bi-heart-pulse-fill text-primary me-2"></i> 
                        HealthLee
                    </h4>
                    <small class="text-muted d-block mt-1">Appointment System</small>
                </a>

                <!-- User Info -->
                <div class="mb-5 pb-4 border-bottom border-secondary">
                    <small class="opacity-75 d-block mb-1">Logged in as</small>
                    <strong class="d-block text-white fs-6">
                        {{ Auth::user()->first_name ?? Auth::user()->name }}
                    </strong>
                    <span class="badge user-badge bg-primary mt-2">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>

                <!-- Navigation Menu -->
                <ul class="nav flex-column">

                    @if(Auth::user()->role === 'patient')
                        <!-- PATIENT MENU -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}" 
                               href="{{ route('patient.dashboard') }}">
                                <i class="bi bi-house-door me-2"></i> <small>Dashboard</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('patient.doctors.*') ? 'active' : '' }}" 
                               href="{{ route('patient.doctors.index') }}">
                                <i class="bi bi-search me-2"></i> <small>Find Doctors</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('patient.appointments.*') ? 'active' : '' }}" 
                               href="{{ route('patient.appointments.index') }}">
                                <i class="bi bi-calendar-check me-2"></i> <small>Appointments</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('notifications.index') ? 'active' : '' }}" 
                               href="{{ route('notifications.index') }}">
                                <i class="bi bi-bell me-2"></i> <small>Notifications</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" 
                               href="{{ route('reports.index') }}">
                                <i class="bi bi-graph-up me-2"></i> <small>Reports</small>
                            </a>
                        </li>

                    @elseif(Auth::user()->role === 'doctor')
                        <!-- DOCTOR MENU -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}" 
                               href="{{ route('doctor.dashboard') }}">
                                <i class="bi bi-house-door me-2"></i> <small>Dashboard</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.appointments.*') ? 'active' : '' }}" 
                               href="{{ route('doctor.appointments.index') }}">
                                <i class="bi bi-calendar-event me-2"></i> <small>Appointments</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.availabilities.*') ? 'active' : '' }}" 
                               href="{{ route('doctor.availabilities.index') }}">
                                <i class="bi bi-clock-history me-2"></i> <small>My Availability</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('doctor.medical-records.index') ? 'active' : '' }}" 
                               href="{{ route('doctor.medical-records.index') }}">
                                <i class="bi bi-file-medical me-2"></i> <small>Medical Record</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('notifications.index') ? 'active' : '' }}" 
                               href="{{ route('notifications.index') }}">
                                <i class="bi bi-bell me-2"></i> <small>Notifications</small>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" 
                               href="{{ route('reports.index') }}">
                                <i class="bi bi-graph-up me-2"></i> <small>Reports</small>
                            </a>
                        </li>
                    @endif

                </ul>
            </div>

            <!-- Logout Section - Better Spacing -->
            <div class="logout-section mt-auto p-4 border-top border-secondary">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="nav-link text-white w-100 text-start p-3 border-0 bg-transparent rounded-3 d-flex align-items-center">
                        <i class="bi bi-box-arrow-right me-3 fs-5"></i> 
                        <span class="fw-medium"><small>Logout</small></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- ==================== MAIN CONTENT ==================== -->
        <div class="flex-grow-1 main-content">
            <!-- Top Navbar -->
            <nav class="top-navbar navbar navbar-expand-lg navbar-light py-3">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-link text-dark d-lg-none me-3" id="sidebarToggle">
                            <i class="bi bi-list fs-3"></i>
                        </button>
                    </div>

                    <div class="ms-auto d-flex align-items-center gap-3">
                        <span class="text-muted small d-none d-md-inline">
                            {{ now()->format('l, d F Y') }}
                        </span>
                        <span class="text-dark fw-medium">
                            {{ Auth::user()->first_name ?? Auth::user()->name }}
                        </span>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom shadow-sm py-3">
    <div class="container-fluid px-4">

        <!-- Mobile Menu Button (for sidebar on small screens) -->
        <button class="navbar-toggler me-3" type="button" 
                data-bs-toggle="offcanvas" 
                data-bs-target="#sidebarOffcanvas" 
                aria-controls="sidebarOffcanvas">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Brand / System Name -->
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
            <i class="fas fa-hospital me-2"></i> HealthCare
        </a>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Right side user info -->
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item me-3">
                        <span class="badge bg-light text-dark d-flex align-items-center gap-2 py-2 px-3">
                            <i class="fas fa-user-circle"></i>
                            <span>
                                {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                                <small class="d-block text-muted">
                                    {{ ucfirst(auth()->user()->role) }}
                                </small>
                            </span>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-cog me-1"></i> Profile
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link text-danger border-0 bg-transparent p-0">
                                <i class="fas fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white px-4" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
<!-- resources/views/layouts/app.blade.php -->
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-Submission') }} - @yield('title')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #6366f1;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
        }
        body { background: #f8f9fa; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%); }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); transition: all 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s; }
        .card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
        .stat-card { border-left: 4px solid var(--primary); }
        .badge-status { padding: 0.5rem 1rem; border-radius: 50px; }
    </style>
</head>
<body>
    <div id="app">
        @guest
            <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                <div class="container">
                    <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                        <i class="fas fa-graduation-cap"></i> {{ config('app.name') }}
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        @else
            <div class="container-fluid">
                <div class="row">
                    <!-- Sidebar -->
                    <div class="col-md-2 sidebar p-0">
                        <div class="p-4 text-white">
                            <h4 class="mb-0"><i class="fas fa-graduation-cap"></i> E-Submit</h4>
                            <small>{{ auth()->user()->isAdmin() ? 'Dosen' : 'Mahasiswa' }}</small>
                        </div>
                        <nav class="nav flex-column px-3">
                            @if(auth()->user()->isAdmin())
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-dashboard me-2"></i> Dashboard
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}" href="{{ route('admin.subjects.index') }}">
                                    <i class="fas fa-book me-2"></i> Mata Kuliah
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}" href="{{ route('admin.assignments.index') }}">
                                    <i class="fas fa-tasks me-2"></i> Tugas
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.submissions.*') ? 'active' : '' }}" href="{{ route('admin.submissions.index') }}">
                                    <i class="fas fa-file-upload me-2"></i> Pengumpulan
                                </a>
                            @else
                                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                                    <i class="fas fa-dashboard me-2"></i> Dashboard
                                </a>
                                <a class="nav-link {{ request()->routeIs('student.assignments.*') ? 'active' : '' }}" href="{{ route('student.assignments.index') }}">
                                    <i class="fas fa-tasks me-2"></i> Tugas Tersedia
                                </a>
                                <a class="nav-link {{ request()->routeIs('student.submissions.*') ? 'active' : '' }}" href="{{ route('student.submissions.index') }}">
                                    <i class="fas fa-history me-2"></i> Riwayat
                                </a>
                            @endif
                            <hr class="border-light">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                                <i class="fas fa-user me-2"></i> Profile
                            </a>
                            <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out me-2"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </nav>
                    </div>

                    <!-- Main Content -->
                    <div class="col-md-10 p-4">
                        <!-- Top Bar -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="mb-0">@yield('title')</h3>
                                <small class="text-muted">@yield('subtitle')</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="me-3 text-muted"><i class="far fa-clock me-1"></i> {{ now()->format('d M Y, H:i') }}</span>
                                <div class="dropdown">
                                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle me-2"></i>{{ auth()->user()->name }}
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                                        <li><a class="dropdown-item" href="{{ route('profile.change-password') }}"><i class="fas fa-key me-2"></i>Ganti Password</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out me-2"></i>Logout</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Alerts -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Content -->
                        @yield('content')
                    </div>
                </div>
            </div>
        @endguest
    </div>

    <script>
        // Auto dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                new bootstrap.Alert(alert).close();
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>

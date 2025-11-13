<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    
    <link rel="icon" type="image/png" href="{{ asset('images/pnp-logo.png') }}">
    <title>Sessions - PMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
</head>

<style>
    
    .app-sidebar {
    background-color: #0b1e39 !important; /* dark blue */
    display: flex;
    flex-direction: column;
    height: 100vh;
    }

    .sidebar-wrapper {
      flex: 1;
      overflow-y: auto;
    }


    .sidebar-footer img {
      width: 180px;
      opacity: 0.9;
    }

    /* Text and icon colors */
    .app-sidebar .nav-link,
    .app-sidebar .nav-header,
    .app-sidebar .brand-text {
      color: #ffffff !important;
    }

    .app-sidebar .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }
    .sidebar-footer {
      margin-top: auto;  /* pushes it to the bottom */
      padding: 120px 0 20px 0; /* top and bottom space */
    }
</style>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Navbar -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <!-- User menu or notifications -->
                </ul>
            </div>
        </nav>

        <!-- Sidebar -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('index') }}" class="brand-link">
                    <img src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">PMS</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Main navigation" data-accordion="false" id="navigation">
                        <!-- Dashboard (lahat ng roles) -->
                        <li class="nav-item menu-open">
                            <a href="{{ route('index') }}" class="nav-link active">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        
                        <!-- DOCUMENTATIONS (lahat ng roles) -->
                        <li class="nav-header">DOCUMENTATIONS</li>
                        
                        <li class="nav-item">
                            <a href="{{ route('alphalist.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-question-circle-fill"></i>
                                <p>Alphalist Records</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('personnel.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-people-fill"></i>
                                <p>Personnel Records</p>
                            </a>
                        </li>
                        
                        <!-- Super Admin lang -->
                        @if(strtolower(Auth::user()->role) === 'super admin')
                            <li class="nav-header">MANAGEMENT</li>

                            <li class="nav-item">
                                <a href="{{ route('sessions.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-clock-history"></i>
                                    <p>Sessions</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-person-check-fill"></i>
                                    <p>User Management</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('history.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-clock-history"></i>
                                    <p>History</p>
                                </a>
                            </li>
                            <!-- ✅ Sidebar Logo at the Very Bottom -->
                            <div class="sidebar-footer text-center mt-auto">
                                <img src="{{ asset('images/sidebar_logo.png') }}" alt="Sidebar Logo">
                            </div>
                        @endif
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">User Sessions</h3>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">

                    <!-- Date Filter Form -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Filter Sessions by Date</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('sessions.index') }}" class="row g-2">
                                <div class="col-md-4">
                                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-filter"></i> Apply Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Recent Users -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Recently Logged In Users</h5>
                        </div>
                        <div class="card-body">
                            @if($recentUsers->isEmpty())
                                <p class="text-muted fst-italic">No recent logins found.</p>
                            @else
                                <ul class="list-group">
                                    @foreach ($recentUsers as $user)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span>{{ $user->name }} ({{ $user->email }})</span>
                                            <span class="badge bg-secondary">
                                                {{ \Carbon\Carbon::parse($user->last_login)->diffForHumans() }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>

                    <!-- Paginated Sessions Table -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">All Sessions ({{ $startDate }} to {{ $endDate }})</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Login Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($paginatedSessions as $session)
                                        <tr>
                                            <td>{{ $session->name }}</td>
                                            <td>{{ $session->email }}</td>
                                            <td>{{ \Carbon\Carbon::parse($session->last_login)->format('Y-m-d H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No sessions found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <!-- Pagination Links -->
                            <div class="mt-3">
                                {{ $paginatedSessions->links() }}
                            </div>
                        </div>
                    </div>

                    <!-- Hourly Breakdown (only if single-day filter) -->
                    @if (!empty($sessions))
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Sessions Breakdown (Hourly) - {{ $startDate }}</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hour</th>
                                            <th>Users</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sessions as $hour => $users)
                                            <tr>
                                                <td>{{ $hour }}</td>
                                                <td>
                                                    @if (count($users) > 0)
                                                        <ul class="mb-0">
                                                            @foreach ($users as $user)
                                                                <li>{{ $user->name }} ({{ $user->email }})</li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <span class="text-muted fst-italic">No logins</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer text-center mt-4">
            <strong>&copy; {{ date('Y') }} PMS.</strong> All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
</body>

</html>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    
    <link rel="icon" type="image/png" href="{{ asset('images/pnp-logo.png') }}">
    <title>Alphalist Records - PMS</title>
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
    <style>
        body {
            font-size: 0.9rem;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .filter-form {
            margin-bottom: 20px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Main Content -->
        <div class="content-wrapper p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">History Records</h2>
                <form method="GET" action="{{ route('history.index') }}" class="d-flex" style="max-width: 400px;">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search records..."
                        value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                </form>
            </div>


            <!-- Alphalist Records -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Alphalist Records</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered table-hover align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Last Name</th>
                                <th>First Name</th>
                                <th>Middle Name</th>
                                <th>Qual</th>
                                <th>Badge Number</th>
                                <th>Birthdate</th>
                                <th>Date Entered Service</th>
                                <th>Designation</th>
                                <th>Designation Date</th>
                                <th>Last Promotion Date</th>
                                <th>Degree Course</th>
                                <th>Trainings</th>
                                <th>PStatus</th>
                                <th>PStatus Date</th>
                                <th>Rank Status</th>
                                <th>Unit</th>
                                <th>Sub Unit</th>
                                <th>Station</th>
                                <th>Gender</th>
                                <th>Civil Status</th>
                                <th>Religion</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>TIN</th>
                                <th>GSIS Number</th>
                                <th>PhilHealth Number</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alphalists as $a)
                                <tr>
                                    <td>{{ $a->rank }}</td>
                                    <td>{{ $a->last_name }}</td>
                                    <td>{{ $a->first_name }}</td>
                                    <td>{{ $a->middle_name }}</td>
                                    <td>{{ $a->qual }}</td>
                                    <td>{{ $a->badge_number }}</td>
                                    <td>{{ $a->birthdate }}</td>
                                    <td>{{ $a->date_entered_service }}</td>
                                    <td>{{ $a->designation }}</td>
                                    <td>{{ $a->designation_date }}</td>
                                    <td>{{ $a->last_promotion_date }}</td>
                                    <td>{{ $a->degree_course }}</td>
                                    <td>{{ $a->trainings }}</td>
                                    <td>{{ $a->pstatus }}</td>
                                    <td>{{ $a->pstatus_date }}</td>
                                    <td>{{ $a->rank_status }}</td>
                                    <td>{{ $a->unit }}</td>
                                    <td>{{ $a->sub_unit }}</td>
                                    <td>{{ $a->station }}</td>
                                    <td>{{ $a->gender }}</td>
                                    <td>{{ $a->civil_status }}</td>
                                    <td>{{ $a->religion }}</td>
                                    <td>{{ $a->email }}</td>
                                    <td>{{ $a->phone_number }}</td>
                                    <td>{{ $a->tin }}</td>
                                    <td>{{ $a->gsis_number }}</td>
                                    <td>{{ $a->philhealth_number }}</td>
                                    <td>{{ $a->address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="28">No Alphalist records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Personnel Records -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Personnel Records</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered table-hover align-middle text-nowrap">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Name</th>
                                <th>Birth Date</th>
                                <th>Age</th>
                                <th>Unit</th>
                                <th>Sub Unit</th>
                                <th>Designation</th>
                                <th>Designation Status</th>
                                <th>PStatus</th>
                                <th>Education</th>
                                <th>Eligibility</th>
                                <th>Training</th>
                                <th>Date Entered Service</th>
                                <th>Time in Grade</th>
                                <th>Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($personnels as $p)
                                <tr>
                                    <td>{{ $p->rank }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->birth_date }}</td>
                                    <td>{{ $p->age }}</td>
                                    <td>{{ $p->unit }}</td>
                                    <td>{{ $p->sub_unit }}</td>
                                    <td>{{ $p->designation }}</td>
                                    <td>{{ $p->designation_status }}</td>
                                    <td>{{ $p->pstatus }}</td>
                                    <td>{{ $p->education }}</td>
                                    <td>{{ $p->eligibility }}</td>
                                    <td>{{ $p->training }}</td>
                                    <td>{{ $p->date_entered_service }}</td>
                                    <td>{{ $p->time_in_grade }}</td>
                                    <td>{{ $p->address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="15">No Personnel records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
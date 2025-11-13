<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>View Personnel Record - PMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

        <!-- Navbar -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item"></li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">View Personnel Record</h3>
                    <div>
                        <a href="{{ route('personnel.index') }}" class="btn btn-secondary">Back to List</a>
                        <a href="{{ route('personnel.edit', $person->id) }}" class="btn btn-warning">Edit</a>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid mt-3">
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr>
                                        <th>Rank</th>
                                        <td>{{ $person->rank }}</td>
                                    </tr>
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $person->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Birth Date</th>
                                        <td>{{ \Carbon\Carbon::parse($person->birth_date)->format('Y-m-d') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Unit</th>
                                        <td>{{ $person->unit }}</td>
                                    </tr>
                                    <tr>
                                        <th>Sub Unit</th>
                                        <td>{{ $person->sub_unit }}</td>
                                    </tr>
                                    <tr>
                                        <th>Designation</th>
                                        <td>{{ $person->designation }}</td>
                                    </tr>
                                    <tr>
                                        <th>Designation Status</th>
                                        <td>{{ $person->designation_status }}</td>
                                    </tr>
                                    <tr>
                                        <th>PStatus</th>
                                        <td>{{ $person->pstatus }}</td>
                                    </tr>
                                    <tr>
                                        <th>Education</th>
                                        <td>{{ $person->education }}</td>
                                    </tr>
                                    <tr>
                                        <th>Eligibility</th>
                                        <td>{{ $person->eligibility }}</td>
                                    </tr>
                                    <tr>
                                        <th>Training</th>
                                        <td>{{ $person->training }}</td>
                                    </tr>
                                    <tr>
                                        <th>Date Entered Service</th>
                                        <td>{{ \Carbon\Carbon::parse($person->date_entered_service)->format('Y-m-d') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Time in Grade</th>
                                        <td>{{ $person->time_in_grade }}</td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $person->address }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer text-center mt-4">
            <strong>Copyright &copy; 2014-2025
                <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
            </strong> All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
</body>

</html>
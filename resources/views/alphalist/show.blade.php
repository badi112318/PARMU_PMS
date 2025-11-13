<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>View Alphalist Record - PMS</title>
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
            <div class="container-fluid mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">View Alphalist Record</h3>
                    <div>
                        <a href="{{ route('alphalist.index') }}" class="btn btn-secondary me-2">Back to List</a>
                        <a href="{{ route('alphalist.edit', $record->id) }}" class="btn btn-warning">Edit</a>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>Rank</th>
                                    <td>{{ $record->rank }}</td>
                                </tr>
                                <tr>
                                    <th>Last Name</th>
                                    <td>{{ $record->last_name }}</td>
                                </tr>
                                <tr>
                                    <th>First Name</th>
                                    <td>{{ $record->first_name }}</td>
                                </tr>
                                <tr>
                                    <th>Middle Name</th>
                                    <td>{{ $record->middle_name }}</td>
                                </tr>
                                <tr>
                                    <th>Qual</th>
                                    <td>{{ $record->qual }}</td>
                                </tr>
                                <tr>
                                    <th>Badge Number</th>
                                    <td>{{ $record->badge_number }}</td>
                                </tr>
                                <tr>
                                    <th>Birthdate</th>
                                    <td>{{ $record->birthdate }}</td>
                                </tr>
                                <tr>
                                    <th>Date Entered Service</th>
                                    <td>{{ $record->date_entered_service }}</td>
                                </tr>
                                <tr>
                                    <th>Designation</th>
                                    <td>{{ $record->designation }}</td>
                                </tr>
                                <tr>
                                    <th>Designation Date</th>
                                    <td>{{ $record->designation_date }}</td>
                                </tr>
                                <tr>
                                    <th>Last Promotion Date</th>
                                    <td>{{ $record->last_promotion_date }}</td>
                                </tr>
                                <tr>
                                    <th>Degree Course</th>
                                    <td>{{ $record->degree_course }}</td>
                                </tr>
                                <tr>
                                    <th>Trainings</th>
                                    <td>{{ $record->trainigs }}</td>
                                </tr>
                                <tr>
                                    <th>PStatus</th>
                                    <td>{{ $record->pstatus }}</td>
                                </tr>
                                <tr>
                                    <th>PStatus Date</th>
                                    <td>{{ $record->pstatus_date }}</td>
                                </tr>
                                <tr>
                                    <th>Rank Status</th>
                                    <td>{{ $record->rank_status }}</td>
                                </tr>
                                <tr>
                                    <th>Unit</th>
                                    <td>{{ $record->unit }}</td>
                                </tr>
                                <tr>
                                    <th>Sub Unit</th>
                                    <td>{{ $record->sub_unit }}</td>
                                </tr>
                                <tr>
                                    <th>Station</th>
                                    <td>{{ $record->station }}</td>
                                </tr>
                                <tr>
                                    <th>Gender</th>
                                    <td>{{ $record->gender }}</td>
                                </tr>
                                <tr>
                                    <th>Civil Status</th>
                                    <td>{{ $record->civil_status }}</td>
                                </tr>
                                <tr>
                                    <th>Religion</th>
                                    <td>{{ $record->religion }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $record->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td>{{ $record->phone_number }}</td>
                                </tr>
                                <tr>
                                    <th>TIN</th>
                                    <td>{{ $record->tin }}</td>
                                </tr>
                                <tr>
                                    <th>GSIS Number</th>
                                    <td>{{ $record->gsis_number }}</td>
                                </tr>
                                <tr>
                                    <th>PhilHealth Number</th>
                                    <td>{{ $record->philhealth_number }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $record->address }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
</body>

</html>
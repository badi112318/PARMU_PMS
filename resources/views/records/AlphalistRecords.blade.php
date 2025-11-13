<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Alphalist Records - PMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
        <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      crossorigin="anonymous" />
</head>

<style>
        /* Lighter background */
    .modal-backdrop.show {
        background-color: rgba(255, 255, 255, 0); /* fully transparent */
        backdrop-filter: blur(5px); /* adjust the blur amount */
        -webkit-backdrop-filter: blur(5px); /* for Safari */
    }

    /* Fully transparent */
    .modal-backdrop.show {
        background-color: transparent;
    }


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
        <main class="app-main">
            <div class="app-content-header py-3">
                <div class="container-fluid">

                    <!-- 🔹 Title and Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="mb-0 text-primary fw-bold">
                            <i class="bi bi-people-fill me-2"></i> Alphalist Records
                        </h3>

                        <div class="d-flex flex-wrap justify-content-end align-items-center gap-2">
                            <!-- +Add Button -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="bi bi-person-plus"></i> Add
                            </button>

                            <!-- View / Edit / Delete Buttons -->
                            <button class="btn btn-warning text-white" id="view-selected">
                                <i class="bi bi-eye"></i> View
                            </button>
                            <button class="btn btn-success" id="edit-selected">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button class="btn btn-danger" id="delete-selected">
                                <i class="bi bi-trash"></i> Delete
                            </button>

                            <!-- Hidden Bulk Delete Form -->
                            <form id="bulkDeleteForm" action="{{ route('alphalist.bulkDelete') }}" method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="ids" id="bulkDeleteIds">
                            </form>
                        </div>
                    </div>

                    <!-- 🔹 Search, Filter & Download Row (Right-Aligned) -->
                    <div class="d-flex flex-wrap justify-content-end align-items-center gap-2">
                        
                        @if (strtolower(Auth::user()->role) === 'super admin')
                            <!-- Download Excel Button -->
                            <a href="{{ route('alphalist.downloadExcel', ['gender' => $gender ?? 'all', 'search' => request('search')]) }}" 
                            id="downloadExcelBtn"
                            class="btn btn-success">
                                <i class="fa fa-download me-1"></i> Download Excel
                            </a>
                        @endif

                        <!-- Search Form -->
                        <form action="{{ route('alphalist.index') }}" method="GET" class="d-flex align-items-center gap-2">
                            <input type="text" name="search" class="form-control" placeholder="Search..." 
                                value="{{ $search ?? '' }}" style="max-width: 250px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('alphalist.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            @endif
                        </form>

                        <!-- Gender Dropdown -->
                        <select id="genderFilter" class="form-select" style="width: auto;">
                            <option value="all" {{ (isset($gender) && $gender == 'all') ? 'selected' : '' }}>All Genders</option>
                            <option value="Male" {{ (isset($gender) && $gender == 'Male') ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ (isset($gender) && $gender == 'Female') ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                </div>
            </div>



            <div class="app-content">
                <div class="container-fluid">
                    <div class="table-responsive">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead class="table-primary">
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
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
                                    <th>Trainigs</th>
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
                                    <th>Pag-IBIG Number</th>
                                    <th>Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($records as $record)
                                    <tr data-id="{{ $record->id }}">
                                        <td><input type="checkbox" class="record-checkbox" value="{{ $record->id }}"></td>
                                        <td>{{ $record->rank }}</td>
                                        <td>{{ $record->last_name }}</td>
                                        <td>{{ $record->first_name }}</td>
                                        <td>{{ $record->middle_name }}</td>
                                        <td>{{ $record->qual }}</td>
                                        <td>{{ $record->badge_number }}</td>
                                        <td>{{ $record->birthdate }}</td>
                                        <td>{{ $record->date_entered_service }}</td>
                                        <td>{{ $record->designation }}</td>
                                        <td>{{ $record->designation_date }}</td>
                                        <td>{{ $record->last_promotion_date }}</td>
                                        <td>{{ $record->degree_course }}</td>
                                        <td>{{ $record->trainigs }}</td>
                                        <td>{{ $record->pstatus }}</td>
                                        <td>{{ $record->pstatus_date }}</td>
                                        <td>{{ $record->rank_status }}</td>
                                        <td>{{ $record->unit }}</td>
                                        <td>{{ $record->sub_unit }}</td>
                                        <td>{{ $record->station }}</td>
                                        <td>{{ $record->gender }}</td>
                                        <td>{{ $record->civil_status }}</td>
                                        <td>{{ $record->religion }}</td>
                                        <td>{{ $record->email }}</td>
                                        <td>{{ $record->phone_number }}</td>

                                        {{-- ✅ Formatted fields --}}
                                        <td>
                                            {{ $record->tin ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{3})/', '$1-$2-$3-$4', $record->tin) : '' }}
                                        </td>
                                        <td>
                                            {{ $record->gsis_number ? preg_replace('/(\d{2})(\d{7})(\d{1})/', '$1-$2-$3', $record->gsis_number) : '' }}
                                        </td>
                                        <td>
                                            {{ $record->philhealth_number ? preg_replace('/(\d{2})(\d{9})(\d{1})/', '$1-$2-$3', $record->philhealth_number) : '' }}
                                        </td>
                                        <td>
                                            {{ $record->pagibig_number ? preg_replace('/(\d{4})(\d{4})(\d{4})/', '$1-$2-$3', $record->pagibig_number) : '' }}
                                        </td>

                                        <td>{{ $record->address }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="30" class="text-center fst-italic text-muted">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </main>
        
        
        <footer class="app-footer text-center mt-4">
            <strong>Copyright &copy; 2014-2025&nbsp;<a href="https://adminlte.io"
                    class="text-decoration-none">AdminLTE.io</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- ----------------- MODALS ----------------- -->

        {{-- ADD MODAL --}}
        <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add Alphalist Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('alphalist.store') }}" method="POST" class="needs-validation">
                @csrf
                <div class="modal-body">
                <div class="row g-3">

                    {{-- Rank --}}
                    <div class="col-md-3">
                    <label class="form-label">Rank</label>
                    <select class="form-select" name="rank" required>
                        <option value="" disabled selected>-- Select Rank --</option>
                        <optgroup label="PCO">
                        <option>PCOL</option>
                        <option>PLTCOL</option>
                        <option>PMAJ</option>
                        <option>PCPT</option>
                        <option>PLT</option>
                        </optgroup>
                        <optgroup label="PNCO">
                        <option>PEMS</option>
                        <option>PCMS</option>
                        <option>PSMS</option>
                        <option>PMSg</option>
                        <option>PSSg</option>
                        <option>PCpl</option>
                        <option>Pat</option>
                        </optgroup>
                        <optgroup label="NUP">
                        <option>NUP</option>
                        </optgroup>
                    </select>
                    </div>

                    {{-- Name Fields --}}
                    <div class="col-md-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control" required>
                    </div>

                    {{-- Other Info --}}
                    <div class="col-md-2">
                    <label class="form-label">Qual</label>
                    <input type="text" name="qual" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Badge Number</label>
                    <input type="text" name="badge_number" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Birthdate</label>
                    <input type="date" name="birthdate" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Date Entered Service</label>
                    <input type="date" name="date_entered_service" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Designation Date</label>
                    <input type="date" name="designation_date" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Last Promotion Date</label>
                    <input type="date" name="last_promotion_date" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Degree Course</label>
                    <input type="text" name="degree_course" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Trainings</label>
                    <input type="text" name="trainigs" class="form-control" required>
                    </div>

                    {{-- PStatus --}}
                    <div class="col-md-2">
                    <label class="form-label">PStatus</label>
                    <select class="form-select" name="pstatus" required>
                        <option value="" disabled selected>-- Select Status --</option>
                        <option value="Active">Active</option>
                        <option value="Retired">Retired</option>
                        <option value="On training">On training</option>
                        <option value="Suspended">Suspended</option>
                    </select>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">PStatus Date</label>
                    <input type="date" name="pstatus_date" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Rank Status</label>
                    <input type="text" name="rank_status" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Sub Unit</label>
                    <input type="text" name="sub_unit" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Station</label>
                    <input type="text" name="station" class="form-control" required>
                    </div>

                    {{-- Gender --}}
                    <div class="col-md-2">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender" required>
                        <option value="" disabled selected>-- Select Gender --</option>
                        <option value="Female">Female</option>
                        <option value="Male">Male</option>
                    </select>
                    </div>

                    <div class="col-md-2">
                    <label class="form-label">Civil Status</label>
                    <input type="text" name="civil_status" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Religion</label>
                    <input type="text" name="religion" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                    </div>

                    {{-- ✅ Numeric fields with validation --}}
                    <div class="col-md-3">
                    <label class="form-label">Phone Number (11 digits)</label>
                    <input type="text" name="phone_number" class="form-control" pattern="\d{11}" maxlength="11" required>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">TIN (12 digits)</label>
                      <input type="text" name="tin" id="tin" class="form-control" maxlength="15" required>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">GSIS Number (10 digits)</label>
                      <input type="text" name="gsis_number" id="gsis_number" class="form-control" maxlength="12" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">PhilHealth Number (12 digits)</label>
                        <input type="text" name="philhealth_number" id="philhealth_number" class="form-control" maxlength="14" required>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">Pag-IBIG Number (12 digits)</label>
                      <input type="text" name="pagibig_number" id="pagibig_number" class="form-control" maxlength="14" required>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" required>
                    </div>

                </div>
                </div>

                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
            </div>
        </div>
        </div>

    {{-- Show modal again if validation fails --}}
    @if ($errors->any())
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('addModal')).show();
    });
    </script>
    @endif
    



    {{-- VIEW MODAL --}}
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header bg-info text-white">
            <h5 class="modal-title">View Alphalist Record</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" id="viewModalBody">
            <p class="text-center text-muted">Select one record to view.</p>
          </div>
        </div>
      </div>
    </div>

    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header bg-warning text-white">
            <h5 class="modal-title">Edit Alphalist Record</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <form id="editModalForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body" id="editModalBody">
              <p class="text-center text-muted">Select one record to edit.</p>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button class="btn btn-warning" type="submit">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>

   {{-- DELETE CONFIRM MODAL --}}
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"> <!-- added modal-dialog-centered -->
        <div class="modal-content">
        <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Confirm Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <p class="mb-0">Are you sure you want to delete the selected record(s)?</p>
            <p class="text-muted small" id="deleteCountInfo"></p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button id="confirmBulkDelete" class="btn btn-danger">Delete</button>
        </div>
        </div>
    </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        // helper
        const getSelectedIds = () => Array.from(document.querySelectorAll('.record-checkbox:checked')).map(i => i.value);

        // Select All checkbox
        document.getElementById('selectAll').addEventListener('change', function () {
            document.querySelectorAll('.record-checkbox').forEach(cb => cb.checked = this.checked);
        });

        // VIEW - open modal and load show partial
        document.getElementById('view-selected').addEventListener('click', function () {
            const ids = getSelectedIds();
            if (ids.length !== 1) {
                alert('Please select exactly one record to view.');
                return;
            }
            const id = ids[0];
            // fetch the show route (should return HTML partial to display inside modal)
            fetch(`{{ url('/alphalist-records') }}/${id}`)
                .then(res => {
                    if (!res.ok) throw new Error('Failed to load record');
                    return res.text();
                })
                .then(html => {
                    document.getElementById('viewModalBody').innerHTML = html;
                    new bootstrap.Modal(document.getElementById('viewModal')).show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Could not load record. Check console for details.');
                });
        });

        // EDIT - fetch edit form and populate modal
        document.getElementById('edit-selected').addEventListener('click', function () {
            const ids = getSelectedIds();
            if (ids.length !== 1) {
                alert('Please select exactly one record to edit.');
                return;
            }
            const id = ids[0];
            fetch(`{{ url('/alphalist-records') }}/${id}/edit`)
                .then(res => {
                    if (!res.ok) throw new Error('Failed to load edit form');
                    return res.text();
                })
                .then(html => {
                    // Expect the edit route to return HTML form inputs (partial)
                    document.getElementById('editModalBody').innerHTML = html;
                    document.getElementById('editModalForm').action = `{{ url('/alphalist-records') }}/${id}`;
                    new bootstrap.Modal(document.getElementById('editModal')).show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Could not load edit form. Check console for details.');
                });
        });

        // DELETE - show confirm modal; on confirm submit bulk delete form
        document.getElementById('delete-selected').addEventListener('click', function () {
            const ids = getSelectedIds();
            if (ids.length === 0) {
                alert('Please select at least one record to delete.');
                return;
            }
            document.getElementById('deleteCountInfo').textContent = `You selected ${ids.length} record(s).`;
            // store in hidden input for non-AJAX submit if needed
            document.getElementById('bulkDeleteIds').value = ids.join(',');
            // Also keep the confirm button action to submit the hidden form
            new bootstrap.Modal(document.getElementById('confirmDeleteModal')).show();
        });

        document.getElementById('confirmBulkDelete').addEventListener('click', function () {
            // submit hidden form which posts ids (comma separated) to the bulkDelete route
            document.getElementById('bulkDeleteForm').submit();
        });

        // gender filter change reload
        const genderFilter = document.getElementById('genderFilter');
        if (genderFilter) {
            genderFilter.addEventListener('change', function () {
                const selectedGender = this.value;
                const url = "{{ route('alphalist.index') }}" + "?gender=" + selectedGender;
                window.location.href = url;
            });
        }
    </script>

    {{-- ✅ JS Validation Script --}}
    <script>
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
            });
        })();
    </script>


    <script>
      document.addEventListener('DOMContentLoaded', function () {

        // formatting patterns
        const patterns = {
          tin: {mask: '###-###-###-###', digits:12},
          gsis_number: {mask: '##-#######-#', digits:10},
          philhealth_number: {mask: '##-#########-#', digits:12},
          pagibig_number: {mask: '####-####-####', digits:12}
        };

        // format digits-only into mask (mask uses # as digit)
        function applyMaskToDigits(digits, mask) {
          let res = '';
          let di = 0;
          for (let i = 0; i < mask.length && di < digits.length; i++) {
            if (mask[i] === '#') {
              res += digits[di++];
            } else {
              // only append separator if there's still digits to follow for readability
              res += mask[i];
            }
          }
          return res;
        }

        // attach single listener safely (prevents duplicates)
        function attachFormatter(el, key) {
          if (!el) return;
          // avoid attaching twice
          if (el.dataset.formatAttached === '1') return;
          el.dataset.formatAttached = '1';

          const mask = patterns[key].mask;
          const maxDigits = patterns[key].digits;

          // input event (typing)
          el.addEventListener('input', function (e) {
            const cursorPos = el.selectionStart;
            const raw = el.value.replace(/\D/g, '').slice(0, maxDigits); // only digits up to max
            const formatted = applyMaskToDigits(raw, mask);
            el.value = formatted;
            // try to keep caret at end (simple approach)
            el.selectionStart = el.selectionEnd = el.value.length;
          });

          // paste event: ensure pasted content is cleaned and formatted
          el.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text');
            const digits = pasted.replace(/\D/g, '').slice(0, maxDigits);
            el.value = applyMaskToDigits(digits, mask);
          });

          // blur event: optional stricter formatting/validation (keeps value even if incomplete)
          el.addEventListener('blur', function () {
            const digits = el.value.replace(/\D/g, '');
            // if you want to enforce full length on blur, uncomment the next line:
            // if (digits.length !== maxDigits) { el.classList.add('is-invalid'); } else { el.classList.remove('is-invalid'); }
            el.value = applyMaskToDigits(digits, mask);
          });
        }

        // attach to add modal fields (static inputs)
        attachFormatter(document.getElementById('tin'), 'tin');
        attachFormatter(document.getElementById('gsis_number'), 'gsis_number');
        attachFormatter(document.getElementById('philhealth_number'), 'philhealth_number');
        attachFormatter(document.getElementById('pagibig_number'), 'pagibig_number');

        // When edit modal is shown (dynamically loaded content), attach formatters and format existing values
        document.addEventListener('shown.bs.modal', function (e) {
          if (e.target && e.target.id === 'editModal') {
            // find inputs inside edit modal (may be dynamically injected)
            const tinEdit = e.target.querySelector('input[name="tin"]');
            const gsisEdit = e.target.querySelector('input[name="gsis_number"]');
            const philEdit = e.target.querySelector('input[name="philhealth_number"]');
            const pagibigEdit = e.target.querySelector('input[name="pagibig_number"]');

            // attach formatter (id might not exist so pass element directly)
            if (tinEdit) attachFormatter(tinEdit, 'tin');
            if (gsisEdit) attachFormatter(gsisEdit, 'gsis_number');
            if (philEdit) attachFormatter(philEdit, 'philhealth_number');
            if (pagibigEdit) attachFormatter(pagibigEdit, 'pagibig_number');

            // format existing values (if backend populated plain digits or already formatted)
            function formatIfPresent(inputEl, key) {
              if (!inputEl) return;
              const digits = inputEl.value.replace(/\D/g, '').slice(0, patterns[key].digits);
              inputEl.value = applyMaskToDigits(digits, patterns[key].mask);
            }
            formatIfPresent(tinEdit, 'tin');
            formatIfPresent(gsisEdit, 'gsis_number');
            formatIfPresent(philEdit, 'philhealth_number');
            formatIfPresent(pagibigEdit, 'pagibig_number');
          }
        });

        // OPTIONAL: before form submit, strip non-digits so server receives clean values (if you prefer)
        // Example for add/edit forms: convert formatted values to digits-only in hidden inputs
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
          form.addEventListener('submit', function (e) {
            // find fields and replace with digits-only (so request sends digits-only)
            ['tin','gsis_number','philhealth_number','pagibig_number'].forEach(name => {
              const el = form.querySelector(`[name="${name}"]`);
              if (el) {
                // if you want to send formatted string to server, skip this block
                // to send digits-only, do:
                const digits = el.value.replace(/\D/g, '');
                // replace value with digits-only (comment out if you want formatted)
                el.value = digits;
              }
            });
          });
        });

      });
    </script>
    <script>
        document.getElementById('downloadExcelBtn').addEventListener('click', function(event) {
            event.preventDefault();

            const downloadUrl = this.getAttribute('href'); 

            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure you want to download this record?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6', 
                cancelButtonColor: '#d33',     
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    // ✅ Proceed to download
                    window.location.href = downloadUrl;
                }
            });
        });
    </script>


    

</body>
</html>

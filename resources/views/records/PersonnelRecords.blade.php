<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    
    <link rel="icon" type="image/png" href="{{ asset('images/pnp-logo.png') }}">
    <title>Personnel Records - PMS</title>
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

        <!-- Main Content -->
        <main class="app-main">
            <div class="app-content-header py-3">
                <div class="container-fluid">

                    <!-- 🔘 Header Title -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="mb-0 text-primary fw-bold">
                            <i class="bi bi-people-fill me-2"></i> Personnel
                        </h3>

                        <!-- 🔘 Action Buttons -->
                        <div class="text-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="bi bi-person-plus"></i> Add
                            </button>
                            <button class="btn btn-warning text-white" id="view-selected">
                                <i class="bi bi-eye"></i> View
                            </button>
                            <button class="btn btn-success" id="edit-selected">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button class="btn btn-danger" id="delete-selected">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>

                    <!-- 🔍 Search Bar -->
                    <div class="d-flex justify-content-end">
                        <form action="{{ route('personnel.index') }}" method="GET" class="d-flex align-items-center" style="gap: 5px;">
                            <input type="text" name="search" class="form-control" placeholder="Search personnel..."
                                value="{{ $search ?? '' }}" style="max-width: 250px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('personnel.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            @endif
                        </form>
                    </div>

                </div>
            </div>

                <!-- Table -->
                <div class="table-responsive mt-4 mx-4">
                    <table class="table table-striped table-bordered table-hover align-middle text-nowrap">
                        <thead class="table-primary">
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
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
                            @forelse ($personnels as $p)
                                <tr>
                                    <td><input type="checkbox" class="record-checkbox" value="{{ $p->id }}"></td>
                                    <td>{{ $p->rank }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->birth_date }}</td>
                                    <td>
                                        @php
                                            $age = \Carbon\Carbon::parse($p->birth_date)->age;
                                        @endphp
                                        {{ $age }}
                                    </td>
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
                                    <td colspan="16" class="text-center fst-italic text-muted">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
        </main>
    </div>

    <!-- ADD MODAL -->
        <div class="modal fade" id="addModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('personnel.store') }}" method="POST" class="modal-content needs-validation" novalidate>
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Add Personnel</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body row g-3">

                        <!-- Rank -->
                        <div class="col-md-3 mb-3">
                            <label for="rank" class="form-label">Rank</label>
                            <select class="form-select" id="rank" name="rank">
                                <option value="" selected disabled>-- Select Rank --</option>

                                <optgroup label="PCO">
                                    <option value="PCOL" {{ old('rank') == 'PCOL' ? 'selected' : '' }}>PCOL</option>
                                    <option value="PLTCOL" {{ old('rank') == 'PLTCOL' ? 'selected' : '' }}>PLTCOL</option>
                                    <option value="PMAJ" {{ old('rank') == 'PMAJ' ? 'selected' : '' }}>PMAJ</option>
                                    <option value="PCPT" {{ old('rank') == 'PCPT' ? 'selected' : '' }}>PCPT</option>
                                    <option value="PLT" {{ old('rank') == 'PLT' ? 'selected' : '' }}>PLT</option>
                                </optgroup>

                                <optgroup label="PNCO">
                                    <option value="PEMS" {{ old('rank') == 'PEMS' ? 'selected' : '' }}>PEMS</option>
                                    <option value="PCMS" {{ old('rank') == 'PCMS' ? 'selected' : '' }}>PCMS</option>
                                    <option value="PSMS" {{ old('rank') == 'PSMS' ? 'selected' : '' }}>PSMS</option>
                                    <option value="PMSg" {{ old('rank') == 'PMSg' ? 'selected' : '' }}>PMSg</option>
                                    <option value="PSSg" {{ old('rank') == 'PSSg' ? 'selected' : '' }}>PSSg</option>
                                    <option value="PCpl" {{ old('rank') == 'PCpl' ? 'selected' : '' }}>PCpl</option>
                                    <option value="Pat" {{ old('rank') == 'Pat' ? 'selected' : '' }}>Pat</option>
                                </optgroup>

                                <optgroup label="NUP">
                                    <option value="NUP" {{ old('rank') == 'NUP' ? 'selected' : '' }}>NUP</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Name -->
                        <div class="col-md-4">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <!-- Birth Date -->
                        <div class="col-md-3">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control" required>
                        </div>

                        <!-- Unit -->
                        <div class="col-md-3">
                            <label class="form-label">Unit</label>
                            <input type="text" name="unit" class="form-control" required>
                        </div>

                        <!-- Sub Unit -->
                        <div class="col-md-3">
                            <label class="form-label">Sub Unit</label>
                            <input type="text" name="sub_unit" class="form-control" required>
                        </div>

                        <!-- Designation -->
                        <div class="col-md-3">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" class="form-control" required>
                        </div>

                        <!-- Designation Status -->
                        <div class="col-md-3">
                            <label class="form-label">Designation Status</label>
                            <input type="text" name="designation_status" class="form-control" required>
                        </div>

                        <!-- Personnel Status -->
                        <div class="mb-3">
                            <label for="pstatus" class="form-label">Personnel Status</label>
                            <select name="pstatus" id="pstatus" class="form-select" required>
                                <option value="" selected disabled>-- Select Status --</option>
                                <option value="Active" {{ old('pstatus') == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Retired" {{ old('pstatus') == 'Retired' ? 'selected' : '' }}>Retired</option>
                                <option value="On Training" {{ old('pstatus') == 'On Training' ? 'selected' : '' }}>On Training</option>
                                <option value="Suspended" {{ old('pstatus') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                            @error('pstatus')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Education -->
                        <div class="col-md-6">
                            <label class="form-label">Education</label>
                            <input type="text" name="education" class="form-control" required>
                        </div>

                        <!-- Eligibility -->
                        <div class="col-md-6">
                            <label class="form-label">Eligibility</label>
                            <input type="text" name="eligibility" class="form-control" required>
                        </div>

                        <!-- Training -->
                        <div class="col-md-6">
                            <label class="form-label">Training</label>
                            <input type="text" name="training" class="form-control" required>
                        </div>

                        <!-- Date Entered Service -->
                        <div class="col-md-6">
                            <label class="form-label">Date Entered Service</label>
                            <input type="date" name="date_entered_service" class="form-control" required>
                        </div>

                        <!-- Time in Grade -->
                        <div class="col-md-6">
                            <label class="form-label">Time in Grade</label>
                            <input type="text" name="time_in_grade" class="form-control" required>
                        </div>

                        <!-- Address -->
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" required></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success" type="submit">Add</button>
                    </div>
                </form>
            </div>
        </div>

    <!-- VIEW MODAL -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">View Personnel Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Rank:</label>
                            <p id="view-rank" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Name:</label>
                            <p id="view-name" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Birth Date:</label>
                            <p id="view-birth_date" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Age:</label>
                            <p id="view-age" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Unit:</label>
                            <p id="view-unit" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sub Unit:</label>
                            <p id="view-sub_unit" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Designation:</label>
                            <p id="view-designation" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Designation Status:</label>
                            <p id="view-designation_status" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">PStatus:</label>
                            <p id="view-pstatus" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Education:</label>
                            <p id="view-education" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Eligibility:</label>
                            <p id="view-eligibility" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Training:</label>
                            <p id="view-training" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date Entered Service:</label>
                            <p id="view-date_entered_service" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Time in Grade:</label>
                            <p id="view-time_in_grade" class="form-control-plaintext"></p>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Address:</label>
                            <p id="view-address" class="form-control-plaintext"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DELETE CONFIRM MODAL --}}
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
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


    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // ✅ Working "Select All" functionality
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.record-checkbox');

            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = this.checked);
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    if (!this.checked) selectAll.checked = false;
                    else if (Array.from(checkboxes).every(c => c.checked)) selectAll.checked = true;
                });
            });
        </script>
</body>
</html>


    <script>
        document.getElementById('view-selected').addEventListener('click', function() {
            const selected = Array.from(document.querySelectorAll('.record-checkbox:checked')).map(cb => cb.value);

            if (selected.length !== 1) {
                alert('Please select exactly one record to view.');
                return;
            }

            const id = selected[0];

            fetch(`/personnel/${id}`)
                .then(res => res.text())
                .then(html => {
                    // Create a container for modal HTML
                    const modalContainer = document.createElement('div');
                    modalContainer.innerHTML = html;
                    document.body.appendChild(modalContainer);

                    // Show modal
                    const modal = new bootstrap.Modal(modalContainer.querySelector('#viewPersonnelModal'));
                    modal.show();

                    // Clean up after close
                    modalContainer.addEventListener('hidden.bs.modal', () => modalContainer.remove());
                })
                .catch(err => alert('Error loading personnel record.'));
        });
    </script>
    <script>
        document.getElementById('edit-selected').addEventListener('click', function() {
            const selected = Array.from(document.querySelectorAll('.record-checkbox:checked')).map(cb => cb.value);

            if (selected.length !== 1) {
                alert('Please select exactly one record to edit.');
                return;
            }

            const id = selected[0];

            fetch(`/personnel/${id}/edit`)
                .then(res => res.text())
                .then(html => {
                    const modalContainer = document.createElement('div');
                    modalContainer.innerHTML = html;
                    document.body.appendChild(modalContainer);

                    const modal = new bootstrap.Modal(modalContainer.querySelector('#editPersonnelModal'));
                    modal.show();

                    modalContainer.addEventListener('hidden.bs.modal', () => modalContainer.remove());
                })
                .catch(() => alert('Error loading edit form.'));
        });
    </script>

        <script>
            (function () {
                'use strict'
                const forms = document.querySelectorAll('.needs-validation')

                Array.from(forms).forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
            })();
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const deleteButton = document.getElementById('delete-selected');
                const confirmButton = document.getElementById('confirmBulkDelete');
                const deleteCountInfo = document.getElementById('deleteCountInfo');
                let selectedIds = [];

                // 🗑️ Show delete modal
                deleteButton.addEventListener('click', function() {
                    selectedIds = Array.from(document.querySelectorAll('.record-checkbox:checked')).map(cb => cb.value);

                    if (selectedIds.length === 0) {
                        alert('Please select at least one record to delete.');
                        return;
                    }

                    // Update modal info
                    deleteCountInfo.textContent = `You are about to delete ${selectedIds.length} record(s). This action cannot be undone.`;

                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                    modal.show();
                });

                // ✅ Confirm delete
                confirmButton.addEventListener('click', function() {
                    fetch("{{ route('personnel.bulkDelete') }}", {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ ids: selectedIds })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Error deleting records.');
                        }
                    })
                    .catch(() => alert('Error connecting to the server.'));
                });
            });
        </script>

</body>
</html>

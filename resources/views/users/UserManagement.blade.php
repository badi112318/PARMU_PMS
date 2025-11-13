<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>User Management - PMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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

    /* Modern Add User Modal Styles */
    .modal-content {
    border-radius: 20px;
    }

    .modal-body {
    background-color: #f8f9fa;
    padding: 30px;
    border-radius: 0 0 20px 20px;
    }

    .input-group .form-control {
    border-radius: 10px 0 0 10px !important;
    padding: 10px 15px;
    }

    .input-group-text {
    border-radius: 0 10px 10px 0 !important;
    cursor: pointer;
    }

    .btn-primary {
    background-color: #007bff;
    border: none;
    font-size: 16px;
    }

    .btn-primary:hover {
    background-color: #0056b3;
    }

    input[type="file"] {
    border-radius: 10px;
    }

    .modal-header h3 {
    font-size: 1.75rem;
    font-weight: 700;
    }

    .text-muted {
    font-size: 0.95rem;
    }
    .modal-backdrop.show {
        background-color: rgba(255, 255, 255, 0); /* fully transparent */
        backdrop-filter: blur(5px); /* adjust the blur amount */
        -webkit-backdrop-filter: blur(5px); /* for Safari */
    }
    .modal-backdrop.show {
        background-color: transparent;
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
                    <h3 class="mb-0">User Management</h3>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

            <div class="d-flex justify-content-end mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus"></i> Add User
                </button>
            </div>


                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover align-middle text-nowrap">
                            <thead class="table-primary">
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="user-checkbox" value="{{ $user->id }}">
                                        </td>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center fst-italic text-muted">No users found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Add User Modal -->
            <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-white border-0 text-center">
                    <h3 class="w-100 fw-bold mb-0" style="color: #0b1e39;">Add User</h3>
                </div>

                <div class="modal-body bg-light">
                    <p class="text-center text-muted mb-4">Register a new membership</p>

                    <form id="registerForm" action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Full Name -->
                    <div class="input-group mb-3">
                        <input type="text" name="name" class="form-control rounded-start" placeholder="Full Name" required>
                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                    </div>

                    <!-- Email -->
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control rounded-start" placeholder="Email" required>
                        <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                    </div>

                    <!-- Gender -->
                    <div class="input-group mb-3">
                        <select name="gender" class="form-control rounded-start" required>
                        <option value="">-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        </select>
                        <span class="input-group-text bg-white"><i class="bi bi-gender-ambiguous"></i></span>
                    </div>

                    <!-- Date of Birth -->
                    <div class="input-group mb-3">
                        <input type="date" name="dob" class="form-control rounded-start" required>
                        <span class="input-group-text bg-white"><i class="bi bi-calendar"></i></span>
                    </div>

                    <!-- Password -->
                    <div class="input-group mb-3">
                        <input type="password" id="password" name="password" class="form-control rounded-start" placeholder="Password" required>
                        <span class="input-group-text bg-white toggle-password" data-target="#password">
                        <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>

                    <!-- Confirm Password -->
                    <div class="input-group mb-3">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control rounded-start" placeholder="Confirm Password" required>
                        <span class="input-group-text bg-white toggle-password" data-target="#password_confirmation">
                        <i class="bi bi-eye-slash-fill"></i>
                        </span>
                    </div>

                    <!-- Profile Picture -->
                    <div class="mb-3 text-center">
                        <label class="fw-semibold mb-1">Profile Picture</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
                    </div>

                    <!-- Register Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                        Register
                        </button>
                    </div>
                    </form>
                </div>
                </div>
            </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer text-center mt-4">
            <strong>Copyright &copy; 2014-2025&nbsp;<a href="https://adminlte.io"
                    class="text-decoration-none">AdminLTE.io</a>.</strong> All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const editBtn = document.getElementById('editSelectedBtn');
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        const bulkDeleteForm = document.getElementById('bulkDeleteForm');
        const bulkDeleteIds = document.getElementById('bulkDeleteIds');

        // Toggle all checkboxes
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = this.checked);
            toggleButtons();
        });

        // Toggle buttons when checkboxes change
        checkboxes.forEach(cb => cb.addEventListener('change', toggleButtons));

        function toggleButtons() {
            const selected = document.querySelectorAll('.user-checkbox:checked');
            editBtn.disabled = selected.length !== 1;
            bulkDeleteBtn.disabled = selected.length === 0;
        }

        // Edit selected user
        editBtn.addEventListener('click', function () {
            const selected = document.querySelectorAll('.user-checkbox:checked');
            if (selected.length === 1) {
                const id = selected[0].value;
                window.location.href = `{{ url('users') }}/${id}/edit`;
            }
        });

        // Bulk delete handler
        bulkDeleteForm.addEventListener('submit', function (e) {
            e.preventDefault();

            let selected = [];
            document.querySelectorAll('.user-checkbox:checked').forEach((el) => {
                selected.push(el.value);
            });

            if (selected.length === 0) {
                alert("Please select at least one user to delete.");
                return;
            }

            bulkDeleteIds.value = selected.join(',');
            this.submit();
        });
    </script>

        <script>
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(icon => {
                icon.addEventListener('click', function () {
                const target = document.querySelector(this.dataset.target);
                const inputType = target.getAttribute('type') === 'password' ? 'text' : 'password';
                target.setAttribute('type', inputType);

                // toggle icon
                const i = this.querySelector('i');
                if (inputType === 'text') {
                    i.classList.remove('bi-eye-slash', 'bi-eye-slash-fill');
                    i.classList.add('bi-eye');
                } else {
                    i.classList.remove('bi-eye');
                    i.classList.add('bi-eye-slash');
                }
                });
            });
        </script>

</body>

</html>
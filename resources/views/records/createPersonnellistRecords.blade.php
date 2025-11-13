<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Add New Personnel - PMS</title>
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
                <ul class="navbar-nav ms-auto">
                    <!-- (Optional) user menu / notification icons -->
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Add New Personnel</h3>
                    <a href="{{ route('personnel.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <form action="{{ route('personnel.store') }}" method="POST">
                                @csrf

                                {{-- Rank --}}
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

                                {{-- Name --}}
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="{{ old('name') }}" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Birth Date --}}
                                <div class="mb-3">
                                    <label for="birth_date" class="form-label">Birth Date</label>
                                    <input type="date" class="form-control" id="birth_date" name="birth_date" required>
                                </div>

                                {{-- Age (auto-calculated) --}}
                                <div class="mb-3">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" class="form-control" id="age" name="age" readonly>
                                </div>

                                {{-- Unit --}}
                                <div class="mb-3">
                                    <label for="unit" class="form-label">Unit</label>
                                    <input type="text" name="unit" id="unit" class="form-control"
                                        value="{{ old('unit') }}">
                                    @error('unit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Sub Unit --}}
                                <div class="mb-3">
                                    <label for="sub_unit" class="form-label">Sub Unit</label>
                                    <input type="text" name="sub_unit" id="sub_unit" class="form-control"
                                        value="{{ old('sub_unit') }}">
                                    @error('sub_unit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Designation --}}
                                <div class="mb-3">
                                    <label for="designation" class="form-label">Designation</label>
                                    <input type="text" name="designation" id="designation" class="form-control"
                                        value="{{ old('designation') }}">
                                    @error('designation')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Designation Status --}}
                                <div class="mb-3">
                                    <label for="designation_status" class="form-label">Designation Status</label>
                                    <input type="text" name="designation_status" id="designation_status"
                                        class="form-control" value="{{ old('designation_status') }}">
                                    @error('designation_status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- PStatus --}}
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

                                {{-- Education --}}
                                <div class="mb-3">
                                    <label for="education" class="form-label">Education</label>
                                    <input type="text" name="education" id="education" class="form-control"
                                        value="{{ old('education') }}">
                                    @error('education')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Eligibility --}}
                                <div class="mb-3">
                                    <label for="eligibility" class="form-label">Eligibility</label>
                                    <input type="text" name="eligibility" id="eligibility" class="form-control"
                                        value="{{ old('eligibility') }}">
                                    @error('eligibility')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Training --}}
                                <div class="mb-3">
                                    <label for="training" class="form-label">Training</label>
                                    <input type="text" name="training" id="training" class="form-control"
                                        value="{{ old('training') }}">
                                    @error('training')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Date Entered of Service --}}
                                <div class="mb-3">
                                    <label for="date_entered_of_service" class="form-label">Date Entered of Service</label>
                                    <input type="date" name="date_entered_of_service" id="date_entered_of_service"
                                        class="form-control" value="{{ old('date_entered_of_service') }}">
                                    @error('date_entered_of_service')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Time in Grade --}}
                                <div class="mb-3">
                                    <label for="time_in_grade" class="form-label">Time in Grade</label>
                                    <input type="text" name="time_in_grade" id="time_in_grade" class="form-control"
                                        value="{{ old('time_in_grade') }}">
                                    @error('time_in_grade')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Address --}}
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea name="address" id="address" rows="2" class="form-control">{{ old('address') }}</textarea>
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Buttons --}}
                                <button type="submit" class="btn btn-success">Save</button>
                                <a href="{{ route('personnel.index') }}" class="btn btn-secondary ms-2">Cancel</a>
                            </form>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>

    <script>
        document.getElementById('birth_date').addEventListener('change', function () {
            const birthDate = new Date(this.value);
            if (!isNaN(birthDate)) {
                const diff = new Date(Date.now() - birthDate.getTime());
                const age = Math.abs(diff.getUTCFullYear() - 1970);
                document.getElementById('age').value = age;
            } else {
                document.getElementById('age').value = '';
            }
        });
    </script>

</body>
</html>

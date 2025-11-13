<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Add Alphalist Record - PMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3>Add New Alphalist Record</h3>
                    <a href="{{ route('alphalist.index') }}" class="btn btn-secondary mb-3">Back to List</a>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('alphalist.store') }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <label for="last_name" class="form-label">Last Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                    value="{{ old('last_name') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="first_name" class="form-label">First Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                    value="{{ old('first_name') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name"
                                    value="{{ old('middle_name') }}">
                            </div>

                            <!-- Remaining fields -->

                            <div class="col-md-3">
                                <label for="qual" class="form-label">Qual</label>
                                <input type="text" class="form-control" id="qual" name="qual" value="{{ old('qual') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="badge_number" class="form-label">Badge Number</label>
                                <input type="text" class="form-control" id="badge_number" name="badge_number"
                                    value="{{ old('badge_number') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="birthdate" class="form-label">Birthdate</label>
                                <input type="date" class="form-control" id="birthdate" name="birthdate"
                                    value="{{ old('birthdate') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_entered_service" class="form-label">Date Entered Service</label>
                                <input type="date" class="form-control" id="date_entered_service"
                                    name="date_entered_service" value="{{ old('date_entered_service') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="designation" class="form-label">Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation"
                                    value="{{ old('designation') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="designation_date" class="form-label">Designation Date</label>
                                <input type="date" class="form-control" id="designation_date" name="designation_date"
                                    value="{{ old('designation_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="last_promotion_date" class="form-label">Last Promotion Date</label>
                                <input type="date" class="form-control" id="last_promotion_date"
                                    name="last_promotion_date" value="{{ old('last_promotion_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="degree_course" class="form-label">Degree Course</label>
                                <input type="text" class="form-control" id="degree_course" name="degree_course"
                                    value="{{ old('degree_course') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="trainigs" class="form-label">Trainigs</label>
                                <input type="text" class="form-control" id="trainigs" name="trainigs"
                                    value="{{ old('trainigs') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="pstatus" class="form-label">PStatus</label>
                                <select class="form-select" id="pstatus" name="pstatus">
                                    <option value="" selected disabled>-- Select Status --</option>
                                    <option value="Active" {{ old('pstatus') == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Retired" {{ old('pstatus') == 'Retired' ? 'selected' : '' }}>Retired</option>
                                    <option value="On training" {{ old('pstatus') == 'On training' ? 'selected' : '' }}>On training</option>
                                    <option value="Suspended" {{ old('pstatus') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="pstatus_date" class="form-label">PStatus Date</label>
                                <input type="date" class="form-control" id="pstatus_date" name="pstatus_date"
                                    value="{{ old('pstatus_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="rank_status" class="form-label">Rank Status</label>
                                <input type="text" class="form-control" id="rank_status" name="rank_status"
                                    value="{{ old('rank_status') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="unit" class="form-label">Unit</label>
                                <input type="text" class="form-control" id="unit" name="unit" value="{{ old('unit') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="sub_unit" class="form-label">Sub Unit</label>
                                <input type="text" class="form-control" id="sub_unit" name="sub_unit"
                                    value="{{ old('sub_unit') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="station" class="form-label">Station</label>
                                <input type="text" class="form-control" id="station" name="station"
                                    value="{{ old('station') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="" selected disabled>-- Select Gender --</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="civil_status" class="form-label">Civil Status</label>
                                <input type="text" class="form-control" id="civil_status" name="civil_status"
                                    value="{{ old('civil_status') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="religion" class="form-label">Religion</label>
                                <input type="text" class="form-control" id="religion" name="religion"
                                    value="{{ old('religion') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="phone_number" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number') }}"
                                    inputmode="numeric" maxlength="11" required>
                                <div class="invalid-feedback">Phone number must be exactly 11 digits.</div>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="tin" class="form-label">TIN</label>
                                <input type="text" class="form-control" id="tin" name="tin" value="{{ old('tin') }}" inputmode="numeric"
                                    maxlength="11" required>
                                <div class="invalid-feedback">TIN must follow format: 123-456-789.</div>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="gsis_number" class="form-label">GSIS Number</label>
                                <input type="text" class="form-control" id="gsis_number" name="gsis_number" value="{{ old('gsis_number') }}"
                                    inputmode="numeric" maxlength="11" required>
                                <div class="invalid-feedback">GSIS Number must be exactly 11 digits.</div>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="philhealth_number" class="form-label">PhilHealth Number</label>
                                <input type="text" class="form-control" id="philhealth_number" name="philhealth_number"
                                    value="{{ old('philhealth_number') }}" inputmode="numeric" maxlength="14" required>
                                <div class="invalid-feedback">PhilHealth must follow format: 12-345678901-2.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address"
                                    value="{{ old('address') }}">
                            </div>

                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Save Record</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <footer class="app-footer text-center mt-4">
            <strong>Copyright &copy; 2014-2025&nbsp;<a href="https://adminlte.io"
                    class="text-decoration-none">AdminLTE.io</a>.</strong> All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
</body>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        function setValidity(input, condition) {
            if (condition) {
                input.classList.remove("is-invalid");
                input.classList.add("is-valid");
            } else {
                input.classList.remove("is-valid");
                input.classList.add("is-invalid");
            }
        }

        // ✅ Phone Number: numbers only, 11 digits
        const phoneInput = document.getElementById("phone_number");
        phoneInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 11);
            setValidity(this, this.value.length === 11);
        });

        // ✅ TIN: auto format xxx-xxx-xxx (9 digits)
        const tinInput = document.getElementById("tin");
        tinInput.addEventListener("input", function () {
            let val = this.value.replace(/\D/g, "").slice(0, 9);
            if (val.length > 6) {
                this.value = val.replace(/(\d{3})(\d{3})(\d{0,3})/, "$1-$2-$3");
            } else if (val.length > 3) {
                this.value = val.replace(/(\d{3})(\d{0,3})/, "$1-$2");
            } else {
                this.value = val;
            }
            setValidity(this, /^\d{3}-\d{3}-\d{3}$/.test(this.value));
        });

        // ✅ GSIS: numbers only, 11 digits
        const gsisInput = document.getElementById("gsis_number");
        gsisInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 11);
            setValidity(this, this.value.length === 11);
        });

        // ✅ PhilHealth: auto format xx-xxxxxxxxx-x (12 digits)
        const philInput = document.getElementById("philhealth_number");
        philInput.addEventListener("input", function () {
            let val = this.value.replace(/\D/g, "").slice(0, 12);
            if (val.length > 11) {
                this.value = val.replace(/(\d{2})(\d{9})(\d{1})/, "$1-$2-$3");
            } else if (val.length > 2) {
                this.value = val.replace(/(\d{2})(\d{0,9})/, "$1-$2");
            } else {
                this.value = val;
            }
            setValidity(this, /^\d{2}-\d{9}-\d{1}$/.test(this.value));
        });
    });
</script>



</html>
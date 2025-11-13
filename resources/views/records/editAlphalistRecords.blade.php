<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Edit Alphalist Record - PMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="container mt-4">
    <h3>Edit Alphalist Record</h3>

    <form action="{{ route('alphalist.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <!-- Rank -->
            <div class="col-md-3">
                <label class="form-label">Rank</label>
                <select class="form-select" name="rank" id="rank">
                    <option value="" disabled>-- Select Rank --</option>
                    <optgroup label="PCO">
                        <option value="PCOL" {{ old('rank', $record->rank) == 'PCOL' ? 'selected' : '' }}>PCOL</option>
                        <option value="PLTCOL" {{ old('rank', $record->rank) == 'PLTCOL' ? 'selected' : '' }}>PLTCOL</option>
                        <option value="PMAJ" {{ old('rank', $record->rank) == 'PMAJ' ? 'selected' : '' }}>PMAJ</option>
                        <option value="PCPT" {{ old('rank', $record->rank) == 'PCPT' ? 'selected' : '' }}>PCPT</option>
                        <option value="PLT" {{ old('rank', $record->rank) == 'PLT' ? 'selected' : '' }}>PLT</option>
                    </optgroup>
                    <optgroup label="PNCO">
                        <option value="PEMS" {{ old('rank', $record->rank) == 'PEMS' ? 'selected' : '' }}>PEMS</option>
                        <option value="PCMS" {{ old('rank', $record->rank) == 'PCMS' ? 'selected' : '' }}>PCMS</option>
                        <option value="PSMS" {{ old('rank', $record->rank) == 'PSMS' ? 'selected' : '' }}>PSMS</option>
                        <option value="PMSg" {{ old('rank', $record->rank) == 'PMSg' ? 'selected' : '' }}>PMSg</option>
                        <option value="PSSg" {{ old('rank', $record->rank) == 'PSSg' ? 'selected' : '' }}>PSSg</option>
                        <option value="PCpl" {{ old('rank', $record->rank) == 'PCpl' ? 'selected' : '' }}>PCpl</option>
                        <option value="Pat" {{ old('rank', $record->rank) == 'Pat' ? 'selected' : '' }}>Pat</option>
                    </optgroup>
                    <optgroup label="NUP">
                        <option value="NUP" {{ old('rank', $record->rank) == 'NUP' ? 'selected' : '' }}>NUP</option>
                    </optgroup>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $record->last_name) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $record->first_name) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $record->middle_name) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Qual</label>
                <input type="text" name="qual" class="form-control" value="{{ old('qual', $record->qual) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Badge Number</label>
                <input type="text" name="badge_number" class="form-control" value="{{ old('badge_number', $record->badge_number) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $record->birthdate) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date Entered Service</label>
                <input type="date" name="date_entered_service" class="form-control" value="{{ old('date_entered_service', $record->date_entered_service) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" value="{{ old('designation', $record->designation) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Designation Date</label>
                <input type="date" name="designation_date" class="form-control" value="{{ old('designation_date', $record->designation_date) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Last Promotion Date</label>
                <input type="date" name="last_promotion_date" class="form-control" value="{{ old('last_promotion_date', $record->last_promotion_date) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Degree Course</label>
                <input type="text" name="degree_course" class="form-control" value="{{ old('degree_course', $record->degree_course) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Trainings</label>
                <input type="text" name="trainigs" class="form-control" value="{{ old('trainigs', $record->trainigs) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">PStatus</label>
                <select class="form-select" name="pstatus" id="pstatus">
                    <option value="" disabled>-- Select Status --</option>
                    <option value="Active" {{ old('pstatus', $record->pstatus) == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Retired" {{ old('pstatus', $record->pstatus) == 'Retired' ? 'selected' : '' }}>Retired</option>
                    <option value="On training" {{ old('pstatus', $record->pstatus) == 'On training' ? 'selected' : '' }}>On training</option>
                    <option value="Suspended" {{ old('pstatus', $record->pstatus) == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">PStatus Date</label>
                <input type="date" name="pstatus_date" class="form-control" value="{{ old('pstatus_date', $record->pstatus_date) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Rank Status</label>
                <input type="text" name="rank_status" class="form-control" value="{{ old('rank_status', $record->rank_status) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Unit</label>
                <input type="text" name="unit" class="form-control" value="{{ old('unit', $record->unit) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Sub Unit</label>
                <input type="text" name="sub_unit" class="form-control" value="{{ old('sub_unit', $record->sub_unit) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Station</label>
                <input type="text" name="station" class="form-control" value="{{ old('station', $record->station) }}">
            </div>

            <div class="col-md-2">
                <label class="form-label">Gender</label>
                <select class="form-select" name="gender" id="gender">
                    <option value="" disabled>-- Select Gender --</option>
                    <option value="Female" {{ old('gender', $record->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Male" {{ old('gender', $record->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Civil Status</label>
                <input type="text" name="civil_status" class="form-control" value="{{ old('civil_status', $record->civil_status) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Religion</label>
                <input type="text" name="religion" class="form-control" value="{{ old('religion', $record->religion) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $record->email) }}">
            </div>

            <!-- Phone -->
            <div class="col-md-3">
                <label for="phone_number" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number"
                    value="{{ old('phone_number', $record->phone_number) }}" maxlength="11" required>
                <div class="invalid-feedback">*</div>
            </div>

            <!-- ✅ TIN -->
            <div class="col-md-3">
                <label for="tin" class="form-label">TIN</label>
                <input type="text" class="form-control dash-input" id="tin" name="tin"
                    value="{{ old('tin', $record->tin) }}" maxlength="15" required>
                <div class="invalid-feedback">*</div>
            </div>

            <!-- ✅ GSIS -->
            <div class="col-md-3">
                <label for="gsis_number" class="form-label">GSIS Number</label>
                <input type="text" class="form-control dash-input" id="gsis_number" name="gsis_number"
                    value="{{ old('gsis_number', $record->gsis_number) }}" maxlength="15" required>
                <div class="invalid-feedback">*</div>
            </div>

            <!-- ✅ PhilHealth -->
            <div class="col-md-3">
                <label for="philhealth_number" class="form-label">PhilHealth Number</label>
                <input type="text" class="form-control dash-input" id="philhealth_number" name="philhealth_number"
                    value="{{ old('philhealth_number', $record->philhealth_number) }}" maxlength="15" required>
                <div class="invalid-feedback">*</div>
            </div>

            <!-- ✅ Pag-IBIG -->
            <div class="col-md-3">
                <label for="pagibig_number" class="form-label">Pag-IBIG No.</label>
                <input type="text" name="pagibig_number" id="pagibig_number" class="form-control dash-input"
                    value="{{ old('pagibig_number', $record->pagibig_number) }}" maxlength="15" required>
                <div class="invalid-feedback">*</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $record->address) }}">
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
            <a href="{{ route('alphalist.index') }}" class="btn btn-secondary px-4">Cancel</a>
            <button type="submit" class="btn btn-success px-4">Update</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>

<!-- ✅ Auto dash formatter -->
<script>
document.querySelectorAll('.dash-input').forEach(input => {
    input.addEventListener('input', function(e) {
        // Remove all non-digits first
        let value = e.target.value.replace(/[^0-9]/g, '');

        // Format automatically: 3-3-3-3 pattern (adjust as needed)
        if (value.length > 3 && value.length <= 6)
            value = value.slice(0, 3) + '-' + value.slice(3);
        else if (value.length > 6 && value.length <= 9)
            value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6);
        else if (value.length > 9)
            value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 9) + '-' + value.slice(9);

        e.target.value = value;
    });
});
</script>

</body>
</html>

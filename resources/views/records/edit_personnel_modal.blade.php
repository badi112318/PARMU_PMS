<!-- EDIT PERSONNEL MODAL -->
<div class="modal fade" id="editPersonnelModal" tabindex="-1" aria-labelledby="editPersonnelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="editPersonnelForm" action="{{ route('personnel.update', $personnel->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="editPersonnelModalLabel">Edit Personnel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-3">

                <!-- Rank -->
                <div class="col-md-3 mb-3">
                    <label for="edit_rank" class="form-label">Rank</label>
                    <select class="form-select" id="edit_rank" name="rank">
                        <option value="" disabled>-- Select Rank --</option>
                        <optgroup label="PCO">
                            <option value="PCOL" {{ $personnel->rank == 'PCOL' ? 'selected' : '' }}>PCOL</option>
                            <option value="PLTCOL" {{ $personnel->rank == 'PLTCOL' ? 'selected' : '' }}>PLTCOL</option>
                            <option value="PMAJ" {{ $personnel->rank == 'PMAJ' ? 'selected' : '' }}>PMAJ</option>
                            <option value="PCPT" {{ $personnel->rank == 'PCPT' ? 'selected' : '' }}>PCPT</option>
                            <option value="PLT" {{ $personnel->rank == 'PLT' ? 'selected' : '' }}>PLT</option>
                        </optgroup>
                        <optgroup label="PNCO">
                            <option value="PEMS" {{ $personnel->rank == 'PEMS' ? 'selected' : '' }}>PEMS</option>
                            <option value="PCMS" {{ $personnel->rank == 'PCMS' ? 'selected' : '' }}>PCMS</option>
                            <option value="PSMS" {{ $personnel->rank == 'PSMS' ? 'selected' : '' }}>PSMS</option>
                            <option value="PMSg" {{ $personnel->rank == 'PMSg' ? 'selected' : '' }}>PMSg</option>
                            <option value="PSSg" {{ $personnel->rank == 'PSSg' ? 'selected' : '' }}>PSSg</option>
                            <option value="PCpl" {{ $personnel->rank == 'PCpl' ? 'selected' : '' }}>PCpl</option>
                            <option value="Pat" {{ $personnel->rank == 'Pat' ? 'selected' : '' }}>Pat</option>
                        </optgroup>
                        <optgroup label="NUP">
                            <option value="NUP" {{ $personnel->rank == 'NUP' ? 'selected' : '' }}>NUP</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Name -->
                <div class="col-md-4">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $personnel->name }}">
                </div>

                <!-- Birth Date -->
                <div class="col-md-3">
                    <label class="form-label">Birth Date</label>
                    <input type="date" name="birth_date" class="form-control" value="{{ $personnel->birth_date }}">
                </div>

                <!-- Unit -->
                <div class="col-md-3">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" class="form-control" value="{{ $personnel->unit }}">
                </div>

                <!-- Sub Unit -->
                <div class="col-md-3">
                    <label class="form-label">Sub Unit</label>
                    <input type="text" name="sub_unit" class="form-control" value="{{ $personnel->sub_unit }}">
                </div>

                <!-- Designation -->
                <div class="col-md-3">
                    <label class="form-label">Designation</label>
                    <input type="text" name="designation" class="form-control" value="{{ $personnel->designation }}">
                </div>

                <!-- Designation Status -->
                <div class="col-md-3">
                    <label class="form-label">Designation Status</label>
                    <input type="text" name="designation_status" class="form-control" value="{{ $personnel->designation_status }}">
                </div>

                <!-- Personnel Status -->
                <div class="col-md-3 mb-3">
                    <label for="edit_pstatus" class="form-label">Personnel Status</label>
                    <select name="pstatus" id="edit_pstatus" class="form-select">
                        <option value="" disabled>-- Select Status --</option>
                        <option value="Active" {{ $personnel->pstatus == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Retired" {{ $personnel->pstatus == 'Retired' ? 'selected' : '' }}>Retired</option>
                        <option value="On Training" {{ $personnel->pstatus == 'On Training' ? 'selected' : '' }}>On Training</option>
                        <option value="Suspended" {{ $personnel->pstatus == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>

                <!-- Education -->
                <div class="col-md-6">
                    <label class="form-label">Education</label>
                    <input type="text" name="education" class="form-control" value="{{ $personnel->education }}">
                </div>

                <!-- Eligibility -->
                <div class="col-md-6">
                    <label class="form-label">Eligibility</label>
                    <input type="text" name="eligibility" class="form-control" value="{{ $personnel->eligibility }}">
                </div>

                <!-- Training -->
                <div class="col-md-6">
                    <label class="form-label">Training</label>
                    <input type="text" name="training" class="form-control" value="{{ $personnel->training }}">
                </div>

                <!-- Date Entered Service -->
                <div class="col-md-6">
                    <label class="form-label">Date Entered Service</label>
                    <input type="date" name="date_entered_service" class="form-control" value="{{ $personnel->date_entered_service }}">
                </div>

                <!-- Time in Grade -->
                <div class="col-md-6">
                    <label class="form-label">Time in Grade</label>
                    <input type="text" name="time_in_grade" class="form-control" value="{{ $personnel->time_in_grade }}">
                </div>

                <!-- Address -->
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control">{{ $personnel->address }}</textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
</div>

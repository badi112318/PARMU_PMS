<!-- View Personnel Modal -->
<div class="modal fade" id="viewPersonnelModal" tabindex="-1" aria-labelledby="viewPersonnelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewPersonnelModalLabel">
                    <i class="bi bi-eye"></i> View Personnel Record
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr><th>Rank</th><td>{{ $personnel->rank }}</td></tr>
                            <tr><th>Name</th><td>{{ $personnel->name }}</td></tr>
                            <tr><th>Birth Date</th><td>{{ $personnel->birth_date }}</td></tr>
                            <tr><th>Age</th><td>{{ $personnel->age }}</td></tr>
                            <tr><th>Unit</th><td>{{ $personnel->unit }}</td></tr>
                            <tr><th>Sub Unit</th><td>{{ $personnel->sub_unit }}</td></tr>
                            <tr><th>Designation</th><td>{{ $personnel->designation }}</td></tr>
                            <tr><th>Designation Status</th><td>{{ $personnel->designation_status }}</td></tr>
                            <tr><th>PStatus</th><td>{{ $personnel->pstatus }}</td></tr>
                            <tr><th>Education</th><td>{{ $personnel->education }}</td></tr>
                            <tr><th>Eligibility</th><td>{{ $personnel->eligibility }}</td></tr>
                            <tr><th>Training</th><td>{{ $personnel->training }}</td></tr>
                            <tr><th>Date Entered Service</th><td>{{ $personnel->date_entered_service }}</td></tr>
                            <tr><th>Time in Grade</th><td>{{ $personnel->time_in_grade }}</td></tr>
                            <tr><th>Address</th><td>{{ $personnel->address }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>

        </div>
    </div>
</div>

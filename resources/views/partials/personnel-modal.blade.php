<!-- Modal for Personnel Record -->
<div class="modal fade" id="personnelModal{{ $history->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Personnel Record Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                @php
$details = json_decode($history->details, true);
                @endphp

                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Rank</th>
                        <td>{{ $details['rank'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{ $details['name'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Birth Date</th>
                        <td>{{ $details['birth_date'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Age</th>
                        <td>{{ $details['age'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Unit</th>
                        <td>{{ $details['unit'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Sub Unit</th>
                        <td>{{ $details['sub_unit'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Designation</th>
                        <td>{{ $details['designation'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Designation Status</th>
                        <td>{{ $details['designation_status'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>PStatus</th>
                        <td>{{ $details['pstatus'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Education</th>
                        <td>{{ $details['education'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Eligibility</th>
                        <td>{{ $details['eligibility'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Training</th>
                        <td>{{ $details['training'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Date Entered Service</th>
                        <td>{{ $details['date_entered_service'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Time in Grade</th>
                        <td>{{ $details['time_in_grade'] ?? '' }}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>{{ $details['address'] ?? '' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Alphalist Record -->
<div class="modal fade" id="alphalistModal{{ $history->id }}" tabindex="-1"
    aria-labelledby="alphalistModalLabel{{ $history->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="alphalistModalLabel{{ $history->id }}">
                    <i class="bi bi-file-earmark-person-fill"></i> Alphalist Record Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                @php
$details = json_decode($history->details, true);
                @endphp

                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>Rank</th>
                            <td>{{ $details['rank'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Last Name</th>
                            <td>{{ $details['last_name'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>First Name</th>
                            <td>{{ $details['first_name'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Middle Name</th>
                            <td>{{ $details['middle_name'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Qual</th>
                            <td>{{ $details['qual'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Badge Number</th>
                            <td>{{ $details['badge_number'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Birthdate</th>
                            <td>{{ $details['birthdate'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Date Entered Service</th>
                            <td>{{ $details['date_entered_service'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Designation</th>
                            <td>{{ $details['designation'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Designation Date</th>
                            <td>{{ $details['designation_date'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Last Promotion Date</th>
                            <td>{{ $details['last_promotion_date'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Degree Course</th>
                            <td>{{ $details['degree_course'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Trainings</th>
                            <td>{{ $details['trainings'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>PStatus</th>
                            <td>{{ $details['pstatus'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>PStatus Date</th>
                            <td>{{ $details['pstatus_date'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Rank Status</th>
                            <td>{{ $details['rank_status'] ?? '' }}</td>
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
                            <th>Station</th>
                            <td>{{ $details['station'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td>{{ $details['gender'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Civil Status</th>
                            <td>{{ $details['civil_status'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Religion</th>
                            <td>{{ $details['religion'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $details['email'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                            <td>{{ $details['phone_number'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>TIN</th>
                            <td>{{ $details['tin'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>GSIS Number</th>
                            <td>{{ $details['gsis_number'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>PhilHealth Number</th>
                            <td>{{ $details['philhealth_number'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $details['address'] ?? '' }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
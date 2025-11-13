<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Alphalist Records PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Alphalist Records</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Qual</th>
                <th>Badge Number</th>
                <th>BirthDate</th>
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
                <th>Phil Health No.</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alphalists as $alphalist)
                <tr>
                    <td>{{ $alphalist->rank }}</td>
                    <td>{{ $alphalist->last_name }}</td>
                    <td>{{ $alphalist->first_name }}</td>
                    <td>{{ $alphalist->middle_name }}</td>
                    <td>{{ $alphalist->qual }}</td>
                    <td>{{ $alphalist->badge_number }}</td>
                    <td>{{ $alphalist->birthdate }}</td>
                    <td>{{ $alphalist->date_entered_service }}</td>
                    <td>{{ $alphalist->designation }}</td>
                    <td>{{ $alphalist->designation_date }}</td>
                    <td>{{ $alphalist->last_promotion_date }}</td>
                    <td>{{ $alphalist->degree_course }}</td>
                    <td>{{ $alphalist->trainigs }}</td>
                    <td>{{ $alphalist->pstatus }}</td>
                    <td>{{ $alphalist->pstatus_date }}</td>
                    <td>{{ $alphalist->rank_status }}</td>
                    <td>{{ $alphalist->unit }}</td>
                    <td>{{ $alphalist->sub_unit }}</td>
                    <td>{{ $alphalist->station }}</td>
                    <td>{{ $alphalist->gender }}</td>
                    <td>{{ $alphalist->civil_status }}</td>
                    <td>{{ $alphalist->religion }}</td>
                    <td>{{ $alphalist->email }}</td>
                    <td>{{ $alphalist->phone_number }}</td>
                    <td>{{ $alphalist->tin }}</td>
                    <td>{{ $alphalist->gsis_number }}</td>
                    <td>{{ $alphalist->phil_health_no }}</td>
                    <td>{{ $alphalist->address }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
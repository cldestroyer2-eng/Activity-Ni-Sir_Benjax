<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Overdue Payments</title>
</head>
<body>
    <h1>Overdue Payments</h1>
    <hr>
    <table border="1" width="100%">
        <thead>
            <tr>
                <th>Debtor</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Aging</th>
                <th>Payable</th>
            </tr>
        </thead>

        <tbody>
            @php $total = 0; @endphp
            @foreach($overdue as $od)
            @php $total += $od->payable; @endphp
            <tr>
                <td>{{ $od->loan->debtor->full_name }}</td>
                <td>{{ $od->loan->debtor->address }}</td>
                <td>{{ $od->debtor->cell_no }}</td>
                <td>{{ $od->format('M d, Y') }}</td>
                <td>
                    @php
                        $diff = \Carbon\Carbon::parse($od->date)->diffInDays($today);
                    @endphp

                        ({{ $diff }} days)
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Add your logic to display overdue payments here -->
</body>
</html>

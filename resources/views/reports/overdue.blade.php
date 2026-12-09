<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Overdue Payments</title>
</head>
<body>
    <h1> Overdue Payments </h1>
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
            <!-- Sample data - replace with actual overdue payment data -->
            @foreach($overdues as $od)
            @php $total += $od->payable; @endphp
                <tr>
                   <td>{{ $od->loan->debtor->full_name }}</td>
                   <td>{{ $od->loan->debtor->full_address }}</td>
                   <td>{{ $od->loan->debtor->cell_no }}</td>
                   <td>{{ $od->date->format('M d, Y') }}</td>
                 <td>
                    @php
                        $diff = (float) $od->date->diffInDays($today);
                    @endphp

                    {{ $diff }}days
                 </td>
                   <td>{{ $od->payable }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h1>Total Receivable: {{ $total }}</h1>
</body>
</html>
        </tbody>
    </table>
</body>
</html>
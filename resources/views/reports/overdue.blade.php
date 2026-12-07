
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overdue Reports</title>
</head>
<body>

    <h1>Overdue Payments</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Balance</th>
                <th>Due Date</th>
                <th>Days Overdue</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($overdues as $od)
                <tr>
                    <td>{{ $od->id }}</td>
                    <td>{{ $od->balance }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($od->date)->format('M d, Y') }}
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($od->date)->diffInDays(now()) }} days
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No overdue payments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

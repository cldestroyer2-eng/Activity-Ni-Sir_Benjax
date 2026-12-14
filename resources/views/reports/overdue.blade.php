@php
    $day = trim((string) request('day'));

    $paymentsByDay = \App\Models\PaidPaymentSchedule::query()
        ->with(['payment', 'paymentSchedule.loan.debtor'])
        ->when($day !== '', function ($query) use ($day) {
            $query->whereHas('payment', fn ($payment) => $payment->whereDate('paid_at', $day));
        })
        ->orderByDesc('payment_id')
        ->orderBy('payment_schedule_id')
        ->get()
        ->groupBy('payment_id')
        ->groupBy(fn ($allocations) => \Carbon\Carbon::parse($allocations->first()->payment->paid_at)->toDateString())
        ->map(fn ($dailyPayments) => $dailyPayments->groupBy(
            fn ($allocations) => $allocations->first()->paymentSchedule->loan->debtor->id
        ));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overdue Reports</title>
</head>
<body>
    <form method="GET" action="{{ url('/reports/overdue') }}">
        <label for="day">Payment date:</label>
        <input id="day" type="date" name="day" value="{{ $day }}">
        <button type="submit">Filter</button>
    </form>

    <br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Time</th>
                <th>Loan ID</th>
                <th>Debtor</th>
                <th>Amount</th>
                <th>Payment Allocation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($paymentsByDay as $paymentDate => $paymentsByDebtor)
                @foreach ($paymentsByDebtor as $debtorPayments)
                    @php
                        $debtor = $debtorPayments->first()->first()->paymentSchedule->loan->debtor;
                    @endphp
                    <tr>
                        <td colspan="4">
                            {{ \Carbon\Carbon::parse($paymentDate)->format('F j, Y') }} —
                            {{ $debtor->fname }} {{ $debtor->lname }}
                        </td>
                        <td><strong>{{ $debtorPayments->count() }} payments made by this person that day</strong></td>
                    </tr>

                    @foreach ($debtorPayments as $allocations)
                        @php
                            $payment = $allocations->first()->payment;
                            $loan = $allocations->first()->paymentSchedule->loan;
                        @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('h:i:s') }}</td>
                        <td>{{ $loan->id }}</td>
                        <td>{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @foreach ($allocations as $allocation)
                                #{{ $allocation->paymentSchedule->id }}
                                {{ $allocation->paymentSchedule->date->format('F j, Y') }}
                                {{ number_format($allocation->amount, 2) }}
                                balance {{ number_format($allocation->paymentSchedule->balance, 2) }}
                                <br>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            @empty
                <tr>
                    <td colspan="5">No payments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

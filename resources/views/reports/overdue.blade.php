@php
    $loanId = trim((string) request('loan_id'));

    // One row per receipt, built from its allocations (paid_payment_schedules).
    $payments = \App\Models\PaidPaymentSchedule::query()
        ->with(['payment', 'paymentSchedule.loan.debtor'])
        ->when($loanId !== '', function ($query) use ($loanId) {
            $query->whereHas('paymentSchedule', fn ($schedule) => $schedule->where('loan_id', $loanId));
        })
        ->orderByDesc('payment_id')
        ->orderBy('payment_schedule_id')
        ->limit(100)
        ->get()
        ->groupBy('payment_id');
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
        <input type="text" name="loan_id" list="loan-ids" value="{{ $loanId }}">
        <datalist id="loan-ids">
            @foreach ($overdues->pluck('loan_id')->unique() as $overdueLoanId)
                <option value="{{ $overdueLoanId }}"></option>
            @endforeach
        </datalist>
        <button type="submit">Go</button>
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
            @forelse ($payments as $allocations)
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
            @empty
                <tr>
                    <td colspan="5">No payments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

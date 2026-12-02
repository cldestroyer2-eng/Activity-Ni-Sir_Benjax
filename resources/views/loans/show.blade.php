<x-layouts.app title="View Loans">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>

    @php
        $balance = $loan->balance;
        $type = strtolower($loan->type); // use the loan's type, not the debtor's

        $rate = match ($type) {
            'monthly' => 0.05,
            'weekly'  => 0.02,
            'daily'   => 0.01,
            default   => 0,
        };

        // Interest applies only when there is still a balance
        $hasBalance = $balance > 0;
        $interest = $hasBalance ? $balance * $rate : 0;
        $totalBalance = $balance + $interest;
    @endphp

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <hr><br>

            <table cellpadding="6" cellspacing="0">
                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Loan ID:</th>
                    <td class="text-2xl font-bold">{{ $loan->id }} </td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Name:</th>
                    <td class="text-2xl font-bold">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Principal:</th>
                    <td class="text-2xl font-bold">₱{{ number_format($loan->principal, 2) }}</td>
                </tr>

                @if ($hasBalance)
                    <tr>
                        <th align="left" class="text-2xl font-bold pr-2">Interest Rate:</th>
                        <td class="text-2xl font-bold">
                            {{ number_format($rate * 100, 0) }}% ({{ ucfirst($type) }})
                        </td>
                    </tr>
                    <tr>
                        <th align="left" class="text-2xl font-bold pr-2">Interest Amount:</th>
                        <td class="text-2xl font-bold">₱{{ number_format($interest, 2) }}</td>
                    </tr>
                @endif

                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Balance:</th>
                    <td class="text-2xl font-bold">₱{{ number_format($loan->balance, 2) }}</td>
                </tr>

                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Total Balance:</th>
                    <td class="text-2xl font-bold">₱{{ number_format($totalBalance, 2) }}</td>
                </tr>

                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Start Date:</th>
                    <td class="text-2xl font-bold">{{ $loan->start_date }}</td>
                </tr>

                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">End Date:</th>
                    <td class="text-2xl font-bold">{{ $loan->end_date }}</td>
                </tr>

                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Status:</th>
                    <td class="text-2xl font-bold">{{ $loan->status }}</td>
                </tr>

                <tr>
                    <th align="left" class="text-2xl font-bold pr-2">Release Date:</th>
                    <td class="text-2xl font-bold">{{ $loan->release_date }}</td>
                </tr>



            </table>
        </div>
    </div>

</x-layouts.app>

<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    @php
        $loans = $debtor->loans;
        $totalPrincipal = $loans->sum('principal');
        $totalBalance = $loans->sum('balance');
    @endphp

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-3xl font-semibold">Debtor Info</h2>
            <hr><br>

            <table cellpadding="6" cellspacing="0">
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Debtor ID:</th>
                    <td class="text-2xl font-bold">{{ $debtor->id }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Name:</th>
                    <td class="text-2xl font-bold">{{ $debtor->lname }}, {{ $debtor->fname }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Total Loans:</th>
                    <td class="text-2xl font-bold">{{ $loans->count() }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Total Principal:</th>
                    <td class="text-2xl font-bold">₱{{ number_format($totalPrincipal, 2) }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Outstanding Balance:</th>
                    <td class="text-2xl font-bold">₱{{ number_format($totalBalance, 2) }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Location:</th>
                    <td class="text-2xl font-bold">{{ $debtor->town }}, {{ $debtor->province }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Phone Number:</th>
                    <td class="text-2xl font-bold">{{ $debtor->cell_no }}</td>
                </tr>
                <tr>
                    <th align="left" class="text-2xl font-bold pr-4">Credit Limit:</th>
                    <td class="text-2xl font-bold">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                </tr>
            </table>
        </div>

        <div>
            <h2 class="text-3xl font-semibold">Loans</h2>
            <hr><br>

            @if ($loans->isEmpty())
                <p>This debtor has no loans.</p>
            @else
                <table border="1" cellpadding="6" cellspacing="0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-2xl px-5 py-3 font-semibold">Loan ID</th>
                            <th scope="col" class="text-2xl px-5 py-3 font-semibold">Type</th>
                            <th scope="col" class="text-2xl px-5 py-3 font-semibold">Terms</th>
                            <th scope="col" class="text-2xl px-5 py-3 font-semibold">Principal</th>
                            <th scope="col" class="text-2xl px-5 py-3 font-semibold">Balance</th>
                            <th scope="col" class="text-2xl px-5 py-3 font-semibold">Occupation</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td scope="row" class="text-2xl px-5 py-3">{{ $loan->id }}</td>
                                <td class="text-2xl px-5 py-3">{{ ucfirst($loan->type) }}</td>
                                <td class="text-2xl px-5 py-3">{{ $loan->terms }}</td>
                                <td class="text-2xl px-5 py-3">₱{{ number_format($loan->principal, 2) }}</td>
                                <td class="text-2xl px-5 py-3">₱{{ number_format($loan->balance, 2) }}</td>
                                <td class="text-2xl px-5 py-3">{{ $loan->debtor->occupation }}</td>
                                <td class="text-2xl px-5 py-3"><a href="{{ url('/loans/' . $loan->id) }}" class="text-blue-500 hover:underline">View</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</x-layouts.app>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <nav aria-label="Main Nav">
        <a href="{{ route('loans.index') }}" aria-current="page">Loans</a>
        <a href="{{ route('debtors.index') }}">Debtors</a>
    </nav>

    <form method="GET" action="{{ route('loans.index') }}">
        <label for="type">Types:</label>
        <select name="type" id="type">
            <option value="">All Types</option>
            @foreach ($loanTypes as $loanType)
                <option value="{{ $loanType }}" @selected(request('type') === $loanType)>{{ ucfirst($loanType) }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Debtor</th>
                <th scope="col">Type</th>
                <th scope="col">Terms</th>
                <th scope="col">Principal</th>
                <th scope="col">Balance</th>
                {{-- <th scope="col">Occupation</th> --}}
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
            @foreach ($loans as $loan)
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                    <td class="px-5 py-4">{{ $loan->id }}</td>
                    <td class="px-5 py-4">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                    <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                    <td class="px-5 py-4">{{ $loan->terms }}</td>
                    <td class="px-5 py-4">₱{{ number_format($loan->principal, 2) }}</td>
                    <td class="px-5 py-4">{{ number_format($loan->balance, 2) }}</td>
                    {{-- <td class="px-5 py-4">{{ $loan->debtor->occupation }}</td> --}}
                    <td class="px-5 py-4 text-right">
                                <a href="{{ url('/loans/' . $loan->id) }}"
                                    aria-label="View {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}"
                                    class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                    View
                                </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($loans->previousPageUrl() || $loans->nextPageUrl())
        <nav aria-label="Pagination Navigation">
            @if ($loans->previousPageUrl())
                <a href="{{ $loans->previousPageUrl() }}">Previous</a>
            @endif
            <span>Page {{ $loans->currentPage() }} of {{ $loans->lastPage() }}</span>

            @if ($loans->nextPageUrl())
                <a href="{{ $loans->nextPageUrl() }}">Next</a>
            @endif
        </nav>
    @endif
</body>
</html>

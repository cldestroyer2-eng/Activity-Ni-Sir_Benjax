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
                <th>ID</th>
                <th>Debtor</th>
                <th>Type</th>
                <th>Terms</th>
                <th>Principal</th>
                <th>Balance</th>
                <th>Occupation</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>{{ number_format($loan->principal, 2) }}</td>
                    <td>{{ number_format($loan->balance, 2) }}</td>
                    <td>{{ $loan->debtor->occupation }}</td>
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

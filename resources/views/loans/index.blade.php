<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loans</title>
</head>
<body>


    <nav aria-label="Main navigation">
            <a href="{{ route('loans.index') }}" aria-current="page">Loans</a>
            <a href="{{ route('debtors.index') }}">Debtors</a>
    </nav>
    
    <form method="GET" action="{{ route('loans.index') }}">
        <label for="type">Filter Type:</label>
        <select id="type" name="type">
            <option value="">All types</option>
            @foreach ($loanTypes as $loanType)
                <option value="{{ $loanType }}" @selected(request('type') === $loanType)>{{ ucfirst($loanType) }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Debtor</th>
                <th scope="col">Type</th>
                <th scope="col">Terms</th>
                <th scope="col">Principal</th>
                <th scope="col">Balance</th>
                <th scope="col">Occupation</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>₱{{ number_format($loan->principal, 2) }}</td>
                    <td>₱{{ number_format($loan->balance, 2) }}</td>
                    <td>{{ $loan->debtor->occupation }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No loans to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($loans->previousPageUrl() || $loans->nextPageUrl())
        <nav aria-label="Pagination">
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

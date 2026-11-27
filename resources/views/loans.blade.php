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
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>₱{{ number_format($loan->principal, 2) }}</td>
                    <td>₱{{ number_format($loan->balance, 2) }}</td>
                    <td>{{ $loan->debtor->occupation }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No loans to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links() }}
</body>
</html>

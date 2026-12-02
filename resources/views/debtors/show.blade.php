<x-layouts.app title="View Debtor">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; Back to debtors</a>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $debtor->fname }} {{ $debtor->lname }}</h1>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Debtor details</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-sm text-stone-500 dark:text-stone-400">Occupation</dt><dd class="mt-1 font-medium">{{ $debtor->occupation }}</dd></div>
                <div><dt class="text-sm text-stone-500 dark:text-stone-400">Contact number</dt><dd class="mt-1 font-medium">{{ $debtor->cell_no }}</dd></div>
                <div><dt class="text-sm text-stone-500 dark:text-stone-400">Email</dt><dd class="mt-1 font-medium">{{ $debtor->email }}</dd></div>
                <div><dt class="text-sm text-stone-500 dark:text-stone-400">Address</dt><dd class="mt-1 font-medium">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd></div>
                <div><dt class="text-sm text-stone-500 dark:text-stone-400">Credit limit</dt><dd class="mt-1 font-medium">&#8369;{{ number_format($debtor->credit_limit, 2) }}</dd></div>
                <div><dt class="text-sm text-stone-500 dark:text-stone-400">Reference</dt><dd class="mt-1 font-medium">{{ $debtor->reference }} ({{ $debtor->reference_no }})</dd></div>
            </dl>
        </section>

        <section class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                <h2 class="text-xl font-semibold">Loans</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ $debtor->loans->count() }} {{ Str::plural('loan', $debtor->loans->count()) }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-stone-50 text-stone-700 dark:bg-stone-950 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Loan</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Terms</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Balance</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($debtor->loans as $loan)
                            <tr>
                                <th scope="row" class="px-5 py-4 font-semibold">
                                    <a href="{{ route('loans.show', $loan) }}" class="text-teal-800 hover:underline dark:text-teal-300">#{{ $loan->id }}</a>
                                </th>
                                <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                                <td class="px-5 py-4">{{ $loan->terms }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">&#8369;{{ number_format($loan->principal, 2) }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">&#8369;{{ number_format($loan->balance, 2) }}</td>
                                <td class="px-5 py-4">{{ ucfirst($loan->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">This debtor has no loans.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>

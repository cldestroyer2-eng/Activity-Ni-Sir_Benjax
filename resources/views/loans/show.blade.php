<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; Back to loans</a>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
            </div>
            <span class="w-fit rounded-full bg-stone-200 px-3 py-1 text-sm font-semibold text-stone-700 dark:bg-stone-800 dark:text-stone-200">
                {{ ucfirst($loan->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-xl font-semibold">Loan details</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Type</dt><dd class="mt-1 font-medium">{{ ucfirst($loan->type) }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Terms</dt><dd class="mt-1 font-medium">{{ $loan->terms }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Principal</dt><dd class="mt-1 font-medium">&#8369;{{ number_format($loan->principal, 2) }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Current balance</dt><dd class="mt-1 font-medium">&#8369;{{ number_format($loan->balance, 2) }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Interest rate</dt><dd class="mt-1 font-medium">{{ number_format($loan->interest_rate, 2) }}%</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Release date</dt><dd class="mt-1 font-medium">{{ $loan->release_date }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Start date</dt><dd class="mt-1 font-medium">{{ $loan->start_date }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">End date</dt><dd class="mt-1 font-medium">{{ $loan->end_date }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-sm text-stone-500 dark:text-stone-400">Remarks</dt><dd class="mt-1 font-medium">{{ $loan->remarks ?: '—' }}</dd></div>
                </dl>
            </section>

            <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold">Debtor</h2>
                        <p class="mt-1 text-lg font-medium">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</p>
                    </div>
                    <a href="{{ route('debtors.show', $loan->debtor) }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">View debtor</a>
                </div>
                <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Occupation</dt><dd class="mt-1 font-medium">{{ $loan->debtor->occupation }}</dd></div>
                    <div><dt class="text-sm text-stone-500 dark:text-stone-400">Contact number</dt><dd class="mt-1 font-medium">{{ $loan->debtor->cell_no }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-sm text-stone-500 dark:text-stone-400">Email</dt><dd class="mt-1 font-medium">{{ $loan->debtor->email }}</dd></div>
                </dl>
            </section>
        </div>

        <section class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                <h2 class="text-xl font-semibold">Recorded payments</h2>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ $payments->count() }} {{ Str::plural('payment', $payments->count()) }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-stone-50 text-stone-700 dark:bg-stone-950 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr>
                                <td class="px-5 py-4">{{ $payment->paid_at->format('M j, Y') }}</td>
                                <td class="px-5 py-4">{{ $payment->receipt_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payor }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">&#8369;{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>

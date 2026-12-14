<x-layouts.app title="Daily Collection Report">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Daily Collection Report</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                Select a date to view payments received on that day.
            </p>
        </div>

        <form method="GET" action="{{ route('reports.daily-collection') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex flex-col gap-1">
                <label for="date" class="text-sm font-medium">Payment date</label>
                <input
                    id="date"
                    name="date"
                    type="date"
                    value="{{ old('date', $selectedDate) }}"
                    required
                    class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100"
                >
                @error('date')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>
            <button
                type="submit"
                class="rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700"
            >
                Generate
            </button>
        </form>

        @if ($selectedDate !== null)
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Time</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Debtor Name</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payment Allocation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            @php
                                $debtor = $payment->paidPaymentSchedules->first()?->paymentSchedule?->loan?->debtor;
                            @endphp
                            <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="px-5 py-4">{{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i A') }}</td>
                                <td class="px-5 py-4 font-medium">
                                    {{ strtoupper($debtor ? $debtor->fname.' '.$debtor->lname : $payment->payor) }}
                                </td>
                                <td class="px-5 py-4 text-right tabular-nums">{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-5 py-4">
                                    @forelse ($payment->paidPaymentSchedules as $allocation)
                                        <div>
                                            {{ $allocation->paymentSchedule->date->format('M Y') }}
                                            {{ number_format($allocation->amount, 2) }}
                                            Bal: {{ number_format($allocation->paymentSchedule->balance, 2) }}
                                        </div>
                                    @empty
                                        <span class="text-stone-500">No allocations</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                    No payments were received on {{ \Carbon\Carbon::parse($selectedDate)->format('F j, Y') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>

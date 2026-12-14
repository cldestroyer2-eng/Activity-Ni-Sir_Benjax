<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function overdue()
    {
        $today = Carbon::now();

        $overdues = PaymentSchedule::where('balance', '>', 0)
            ->where('date', '<', $today)
            ->orderBy('date', 'asc')
            ->limit(100)
            ->get();

        return view('reports.overdue', [
            'overdues' => $overdues,
            'today' => $today,
        ]);
    }

    public function dailyCollection(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['sometimes', 'required', 'date_format:Y-m-d'],
        ]);

        $selectedDate = $validated['date'] ?? null;

        $payments = $selectedDate === null
            ? collect()
            : Payment::query()
                ->with(['paidPaymentSchedules.paymentSchedule.loan.debtor'])
                ->whereDate('paid_at', $selectedDate)
                ->orderBy('paid_at')
                ->get();

        return view('reports.daily-collection', [
            'selectedDate' => $selectedDate,
            'payments' => $payments,
        ]);
    }
}

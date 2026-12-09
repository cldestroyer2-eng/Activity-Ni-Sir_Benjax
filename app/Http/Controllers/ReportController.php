<?php

namespace App\Http\Controllers;

use App\Models\PaymentSchedule;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function overdue()
    {
        $today = Carbon::now();

        $overdues = PaymentSchedule::where('balance', '>', 0)
            ->where('date', '<', $today)
            ->limit(100)
            ->orderBy('date', 'ASC')
            ->get();

        return view('reports.overdue', [
            'overdues' => $overdues,
            'today' => $today,
        ]);
    }
}

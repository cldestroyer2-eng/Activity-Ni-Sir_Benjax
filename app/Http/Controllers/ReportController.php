<?php
namespace App\Http\Controllers;

use App\Models\PaymentSchedule;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function overdue()
    {
        $today = \Carbon\Carbon::now();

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
}

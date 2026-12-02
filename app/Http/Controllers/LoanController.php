<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $loanTypes = ['daily', 'weekly', 'monthly'];
        $validated = $request->validate([
            'type' => ['nullable', Rule::in($loanTypes)],
        ]);

        $loans = Loan::query()
            ->join('debtors', 'debtors.id', '=', 'loans.debtor_id')
            ->select('loans.*')
            ->with(['debtor:id,fname,lname,occupation', 'paymentSchedules'])
            ->when($validated['type'] ?? null, function (Builder $query, string $type): void {
                $query->where('loans.type', $type);
            })
            ->orderBy('loans.id')
            ->orderBy('debtors.lname')
            ->orderBy('debtors.fname')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'loanTypes' => $loanTypes,
        ]);
    }
}

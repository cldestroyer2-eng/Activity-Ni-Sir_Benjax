<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use App\Models\Loan;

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
            ->with('debtor:id,fname,lname,occupation' ,'paymentSchedules')            ->when($validated['type'] ?? null, function (Builder $query, string $type): void {
            $query->where('loans.type', $type);
            })
            ->orderBy('debtors.lname')
            ->orderBy('debtors.fname')
            ->orderBy('loans.id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'loanTypes' => $loanTypes,
        ]);
    }


    public function show(Loan $loan): View
    {
        $loan->load([
            'debtor',
            'paymentSchedules' => fn ($query) => $query->orderBy('date')->orderBy('id'),
        ]);

        return view ('loans.show', ['loan' => $loan]);
    }
}

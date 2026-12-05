<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoanRequest;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;

class LoanController extends Controller
{
    public function __construct(private LoanService $loanService)
    {
    }

    public function index()
    {
        $loans = Loan::with(['user', 'equipment', 'reservation'])->latest()->paginate(15);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $users = User::all();
        $equipment = Equipment::where('status', 'available')->get();
        return view('loans.create', compact('users', 'equipment'));
    }

    public function store(LoanRequest $request)
    {
        // O serviço verifica se o equipamento está livre e atualiza o seu estado
        $this->loanService->createLoan($request->validated());

        return redirect()->route('loans.index')->with('success', 'Empréstimo registado com sucesso.');
    }

    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        return view('loans.edit', compact('loan'));
    }

    public function update(LoanRequest $request, Loan $loan)
    {
        // Na edição só se alteram a data prevista de entrega e o estado (ativo/em atraso)
        $this->loanService->updateLoan($loan, $request->safe()->only(['expected_return_at', 'status']));

        return redirect()->route('loans.index')->with('success', 'Empréstimo atualizado com sucesso.');
    }

    public function destroy(Loan $loan)
    {
        $this->loanService->deleteLoan($loan);
        return redirect()->route('loans.index')->with('success', 'Empréstimo eliminado com sucesso.');
    }
}

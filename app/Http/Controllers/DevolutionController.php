<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevolutionRequest;
use App\Models\Devolution;
use App\Models\Loan;
use App\Services\LoanService;

class DevolutionController extends Controller
{
    public function __construct(private LoanService $loanService)
    {
    }

    public function index()
    {
        $devolutions = Devolution::with(['loan.equipment', 'loan.user', 'receiver'])->latest()->paginate(15);
        return view('devolutions.index', compact('devolutions'));
    }

    public function create()
    {
        // Empréstimos ainda em aberto, incluindo os que estão em atraso
        $activeLoans = Loan::whereIn('status', ['active', 'overdue'])->with(['equipment', 'user'])->get();
        return view('devolutions.create', compact('activeLoans'));
    }

    public function store(DevolutionRequest $request)
    {
        $validated = $request->validated();
        $loan = Loan::findOrFail($validated['loan_id']);

        // Quem regista a devolução é sempre o utilizador autenticado (admin ou gestor)
        $this->loanService->registerDevolution($loan, $validated, auth()->id());

        return redirect()->route('devolutions.index')->with('success', 'Devolução registada com sucesso.');
    }

    public function show(Devolution $devolution)
    {
        return view('devolutions.show', compact('devolution'));
    }

    public function edit(Devolution $devolution)
    {
        return view('devolutions.edit', compact('devolution'));
    }

    public function update(DevolutionRequest $request, Devolution $devolution)
    {
        // Na edição só se alteram a condição e as observações
        $devolution->update($request->safe()->only(['condition_on_return', 'observations']));

        return redirect()->route('devolutions.index')->with('success', 'Devolução atualizada com sucesso.');
    }

    public function destroy(Devolution $devolution)
    {
        // Volta a abrir o empréstimo e recalcula o estado do equipamento
        $this->loanService->deleteDevolution($devolution);
        return redirect()->route('devolutions.index')->with('success', 'Registo de devolução eliminado com sucesso.');
    }
}

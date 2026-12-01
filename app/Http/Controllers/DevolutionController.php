<?php

namespace App\Http\Controllers;

use App\Models\Devolution;
use App\Models\Loan;
use App\Http\Requests\DevolutionRequest;

class DevolutionController extends Controller
{
    public function index()
    {
        $devolutions = Devolution::with(['loan.equipment', 'loan.user', 'receiver'])->get();
        return view('devolutions.index', compact('devolutions'));
    }

    public function create()
    {
        $activeLoans = Loan::where('status', 'active')->with(['equipment', 'user'])->get();
        return view('devolutions.create', compact('activeLoans'));
    }

    public function store(DevolutionRequest $request)
    {
        $validated = $request->validated();
        // Quem regista a devolução é sempre o admin autenticado
        $validated['received_by_user_id'] = auth()->id();

        $devolution = Devolution::create($validated);

        // Atualiza o estado do empréstimo para devolvido
        $loan = $devolution->loan;
        $loan->update(['status' => 'returned']);

        // Atualiza o estado do equipamento dependendo da condição da devolução
        $newEquipmentStatus = ($validated['condition_on_return'] === 'good') ? 'available' : 'maintenance';
        $loan->equipment->update(['status' => $newEquipmentStatus]);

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
        $devolution->delete();
        return redirect()->route('devolutions.index')->with('success', 'Registo de devolução eliminado com sucesso.');
    }
}

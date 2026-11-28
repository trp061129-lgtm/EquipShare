<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'equipment', 'reservation'])->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $users = User::all();
        $equipment = Equipment::where('status', 'available')->get();
        return view('loans.create', compact('users', 'equipment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'serial_number' => 'required|exists:equipment,serial_number',
            'borrowed_at' => 'required|date',
            'expected_return_at' => 'required|date|after:borrowed_at',
        ]);

        $validated['status'] = 'active';

        $loan = Loan::create($validated);

        // Atualiza o estado do equipamento para emprestado
        $loan->equipment->update(['status' => 'borrowed']);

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

    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'expected_return_at' => 'required|date',
            'status' => 'required|string',
        ]);

        $loan->update($validated);

        return redirect()->route('loans.index')->with('success', 'Empréstimo atualizado com sucesso.');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Empréstimo eliminado com sucesso.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Unavailability;
use App\Models\Equipment;
use Illuminate\Http\Request;

class UnavailabilityController extends Controller
{
    public function index()
    {
        $unavailabilities = Unavailability::with('equipment')->get();
        return view('unavailabilities.index', compact('unavailabilities'));
    }

    public function create()
    {
        $equipment = Equipment::all();
        return view('unavailabilities.create', compact('equipment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial_number' => 'required|exists:equipment,serial_number',
            'reason' => 'required|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $unavailability = Unavailability::create($validated);

        // Coloca o equipamento em manutenção/indisponível
        $unavailability->equipment->update(['status' => 'maintenance']);

        return redirect()->route('unavailabilities.index')->with('success', 'Indisponibilidade registada com sucesso.');
    }

    public function show(Unavailability $unavailability)
    {
        return view('unavailabilities.show', compact('unavailability'));
    }

    public function edit(Unavailability $unavailability)
    {
        $equipment = Equipment::all();
        return view('unavailabilities.edit', compact('unavailability', 'equipment'));
    }

    public function update(Request $request, Unavailability $unavailability)
    {
        $validated = $request->validate([
            'reason' => 'required|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $unavailability->update($validated);

        // Se a data de fim estiver preenchida, liberta o equipamento de volta para disponível
        if (!empty($validated['end_date']) && now()->greaterThanOrEqualTo($validated['end_date'])) {
            $unavailability->equipment->update(['status' => 'available']);
        }

        return redirect()->route('unavailabilities.index')->with('success', 'Indisponibilidade atualizada com sucesso.');
    }

    public function destroy(Unavailability $unavailability)
    {
        $equipment = $unavailability->equipment;
        $unavailability->delete();

        // Repõe o equipamento como disponível ao apagar a indisponibilidade
        $equipment->update(['status' => 'available']);

        return redirect()->route('unavailabilities.index')->with('success', 'Indisponibilidade removida com sucesso.');
    }
}

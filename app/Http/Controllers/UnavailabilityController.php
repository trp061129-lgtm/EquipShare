<?php

namespace App\Http\Controllers;

use App\Models\Unavailability;
use App\Models\Equipment;
use App\Http\Requests\UnavailabilityRequest;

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

    public function store(UnavailabilityRequest $request)
    {
        $unavailability = Unavailability::create($request->validated());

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

    public function update(UnavailabilityRequest $request, Unavailability $unavailability)
    {
        // O equipamento de uma indisponibilidade não muda na edição
        $validated = $request->safe()->except(['serial_number']);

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

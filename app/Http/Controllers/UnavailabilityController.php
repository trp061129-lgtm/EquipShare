<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnavailabilityRequest;
use App\Models\Equipment;
use App\Models\Unavailability;
use App\Services\EquipmentService;

class UnavailabilityController extends Controller
{
    public function __construct(private EquipmentService $equipmentService)
    {
    }

    public function index()
    {
        $unavailabilities = Unavailability::with('equipment')->latest()->paginate(15);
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

        // Só fica em manutenção se a indisponibilidade já estiver em vigor e não estiver emprestado
        $this->equipmentService->refreshStatus($unavailability->equipment);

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
        $unavailability->update($request->safe()->except(['serial_number']));

        // Ao fechar a indisponibilidade (data de fim), o equipamento volta a ficar disponível
        $this->equipmentService->refreshStatus($unavailability->equipment);

        return redirect()->route('unavailabilities.index')->with('success', 'Indisponibilidade atualizada com sucesso.');
    }

    public function destroy(Unavailability $unavailability)
    {
        $equipment = $unavailability->equipment;
        $unavailability->delete();

        $this->equipmentService->refreshStatus($equipment);

        return redirect()->route('unavailabilities.index')->with('success', 'Indisponibilidade removida com sucesso.');
    }
}

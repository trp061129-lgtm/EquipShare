<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Services\EquipmentService;

class EquipmentController extends Controller
{
    public function __construct(EquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    public function index()
    {
        // Get filtered equipments based on search and filter criteria
        $search = request('search');
        $category = request('category');
        $status = request('status');
        
        $equipments = $this->equipmentService->getFilteredEquipments($search, $category, $status);

        // Get unique categories for the select dropdown
        $categories = $this->equipmentService->getCategories();

        return view('equipment.index', compact('equipments', 'categories'));
    }

    public function create()
    {
        return view('equipment.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'serial_number' => 'nullable|string|unique:equipment',
            'category' => 'nullable|string',
            'status' => 'required|string',
        ]);

        Equipment::create($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipamento criado com sucesso.');
    }

    public function show(Equipment $equipment)
    {
        return view('equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        return view('equipment.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'serial_number' => 'nullable|string|unique:equipment,serial_number,' . $equipment->id,
            'category' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipment.index')->with('success', 'Equipamento eliminado com sucesso.');
    }
}

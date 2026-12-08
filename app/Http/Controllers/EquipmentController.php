<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Services\EquipmentService;
use App\Http\Requests\EquipmentRequest;

class EquipmentController extends Controller
{
    public function __construct(private EquipmentService $equipmentService)
    {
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
        // Categorias existentes, sugeridas no formulário para manter os nomes iguais
        $categories = $this->equipmentService->getCategories();

        return view('equipment.create', compact('categories'));
    }

    public function store(EquipmentRequest $request)
    {
        $this->equipmentService->createEquipment($request->validated(), $request->file('image'));

        return redirect()->route('equipment.index')->with('success', 'Equipamento criado com sucesso.');
    }

    public function show(Equipment $equipment)
    {
        return view('equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = $this->equipmentService->getCategories();

        return view('equipment.edit', compact('equipment', 'categories'));
    }

    public function update(EquipmentRequest $request, Equipment $equipment)
    {
        $this->equipmentService->updateEquipment(
            $equipment,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return redirect()->route('equipment.index')->with('success', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipment $equipment)
    {
        // Apaga também a imagem do equipamento
        $this->equipmentService->deleteEquipment($equipment);
        return redirect()->route('equipment.index')->with('success', 'Equipamento eliminado com sucesso.');
    }
}

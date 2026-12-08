<?php

namespace App\Http\Controllers;

use App\Services\EquipmentService;

class HomeController extends Controller
{
    public function __construct(private EquipmentService $equipmentService)
    {
    }

    public function index()
    {
        // Obtém até 6 equipamentos disponíveis para mostrar na página inicial
        $featuredEquipment = $this->equipmentService->getFeaturedEquipments(6);

        // Categorias com quantos equipamentos estão disponíveis em cada uma
        $categories = $this->equipmentService->getCategorySummary();

        return view('home', compact('featuredEquipment', 'categories'));
    }
}

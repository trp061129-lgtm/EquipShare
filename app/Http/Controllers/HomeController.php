<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Services\EquipmentService;

class HomeController extends Controller
{
    public function __construct(EquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    public function index()
    {
        // Obtém até 6 equipamentos disponíveis para mostrar na página inicial
        $featuredEquipment = $this->equipmentService->getFeaturedEquipments(6);

        return view('home', compact('featuredEquipment'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\Loan;
use App\Services\EquipmentService;

class DashboardController extends Controller
{
    public function __construct(EquipmentService $equipmentService)
    {
        $this->equipmentService = $equipmentService;
    }

    public function index()
    {
        // Verifica se o utilizador autenticado é administrador
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Acesso restrito a administradores.');
        }

        // Métricas para o dashboard
        $metrics = $this->equipmentService->getCountsByStatus();
        $availableEquipment = $metrics['available'];
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $activeLoans = Loan::where('status', 'active')->count();

        return view('dashboard', compact(
            'availableEquipment',
            'pendingReservations',
            'activeLoans'
        ));
    }
}

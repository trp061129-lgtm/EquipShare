<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Loan;
use App\Services\EquipmentService;

class DashboardController extends Controller
{
    public function __construct(private EquipmentService $equipmentService)
    {
    }

    public function index()
    {
        // O acesso já é restrito a administradores pelo gate 'access-admin' na rota
        // Métricas para o dashboard
        $metrics = $this->equipmentService->getCountsByStatus();
        $availableEquipment = $metrics['available'];
        $maintenanceEquipment = $metrics['maintenance'];
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $activeLoans = Loan::where('status', 'active')->count();
        $overdueLoans = Loan::where('status', 'overdue')->count();

        // Ocupação por categoria: quantos equipamentos de cada categoria não estão disponíveis
        $categories = $this->equipmentService->getCategorySummary();

        return view('dashboard', compact(
            'availableEquipment',
            'maintenanceEquipment',
            'pendingReservations',
            'activeLoans',
            'overdueLoans',
            'categories'
        ));
    }
}

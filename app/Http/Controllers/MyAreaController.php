<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Reservation;

/**
 * Área pessoal (RF15): reservas em curso, empréstimos por devolver,
 * histórico de empréstimos e alertas de devolução do utilizador autenticado.
 */
class MyAreaController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Empréstimos por devolver, os mais urgentes primeiro
        $openLoans = Loan::with('equipment')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'overdue'])
            ->orderBy('expected_return_at')
            ->get();

        // Alertas: em atraso, ou a entregar nas próximas 48 horas
        $overdueLoans = $openLoans->filter(fn (Loan $loan) => $loan->status === 'overdue' || $loan->expected_return_at->isPast());
        $dueSoonLoans = $openLoans->diff($overdueLoans)
            ->filter(fn (Loan $loan) => $loan->expected_return_at->lte(now()->addHours(48)));

        // Reservas ainda por decidir ou aprovadas e por levantar
        $upcomingReservations = Reservation::with('equipment')
            ->where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status', 'pending')
                    ->orWhere(fn ($q) => $q->where('status', 'approved')->whereDoesntHave('loan'));
            })
            ->where('requested_end_date', '>=', now())
            ->orderBy('requested_start_date')
            ->get();

        // Histórico: empréstimos já devolvidos
        $pastLoans = Loan::with(['equipment', 'devolution'])
            ->where('user_id', $user->id)
            ->where('status', 'returned')
            ->latest('borrowed_at')
            ->take(10)
            ->get();

        return view('my-area', compact('openLoans', 'overdueLoans', 'dueSoonLoans', 'upcomingReservations', 'pastLoans'));
    }
}

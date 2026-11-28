<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Equipment;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Se for admin, vê todas. Se for utilizador comum, vê apenas as suas.
        if ($user->isAdmin()) {
            $reservations = Reservation::with(['user', 'equipment'])->latest()->get();
        } else {
            $reservations = Reservation::with(['equipment'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('reservations.index', compact('reservations'));
    }

    // Novos métodos para o Administrador aceitar ou rejeitar reservas
    public function accept(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $reservation->update(['status' => 'accepted']);

        return redirect()->route('reservations.index')->with('success', 'Reserva aceite com sucesso.');
    }

    public function reject(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $reservation->update(['status' => 'rejected']);

        return redirect()->route('reservations.index')->with('success', 'Reserva rejeitada com sucesso.');
    }

    public function create(Request $request)
    {
        $equipment = Equipment::where('status', 'available')->get();
        $selectedSerialNumber = $request->get('serial_number'); 

        return view('reservations.create', compact('equipment', 'selectedSerialNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial_number' => 'required|exists:equipment,serial_number',
            'requested_start_date' => 'required|date|after_or_equal:today',
            'requested_end_date' => 'required|date|after:requested_start_date',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reserva efetuada com sucesso.');
    }
}

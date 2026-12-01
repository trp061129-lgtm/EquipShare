<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Services\EquipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function __construct(private EquipmentService $equipmentService)
    {
    }

    public function index()
    {
        $user = auth()->user();

        // Se for admin, vê todas. Se for utilizador comum, vê apenas as suas.
        if ($user->isAdmin()) {
            $reservations = Reservation::with(['user', 'equipment', 'loan'])->latest()->get();
        } else {
            $reservations = Reservation::with(['equipment', 'loan'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('reservations.index', compact('reservations'));
    }

    // Métodos para o Administrador aceitar ou rejeitar reservas
    public function accept(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Só é possível aprovar reservas pendentes.');
        }

        // RF07: não aprovar se entretanto o equipamento ficou ocupado nessas datas
        $conflict = $this->equipmentService->findConflict(
            $reservation->serial_number,
            $reservation->requested_start_date,
            $reservation->requested_end_date,
            $reservation->id
        );

        if ($conflict) {
            return back()->with('error', 'Não foi possível aprovar: ' . $conflict);
        }

        $reservation->update(['status' => 'approved']);

        return redirect()->route('reservations.index')->with('success', 'Reserva aprovada com sucesso.');
    }

    public function reject(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $reservation->update(['status' => 'rejected']);

        return redirect()->route('reservations.index')->with('success', 'Reserva rejeitada com sucesso.');
    }

    // RF09: o administrador cancela uma reserva pendente ou aprovada
    public function cancel(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if (!in_array($reservation->status, ['pending', 'approved']) || $reservation->loan) {
            return back()->with('error', 'Esta reserva já não pode ser cancelada.');
        }

        $reservation->update(['status' => 'canceled']);

        return redirect()->route('reservations.index')->with('success', 'Reserva cancelada com sucesso.');
    }

    // RF10: converte uma reserva aprovada num empréstimo no momento do levantamento
    public function convertToLoan(Reservation $reservation)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($reservation->status !== 'approved') {
            return back()->with('error', 'Só reservas aprovadas podem ser convertidas em empréstimo.');
        }

        if ($reservation->loan) {
            return back()->with('error', 'Esta reserva já foi convertida em empréstimo.');
        }

        $equipment = $reservation->equipment;

        if (!$equipment || $equipment->status !== 'available') {
            return back()->with('error', 'O equipamento não está disponível para levantamento neste momento.');
        }

        DB::transaction(function () use ($reservation, $equipment) {
            Loan::create([
                'reservation_id' => $reservation->id,
                'user_id' => $reservation->user_id,
                'serial_number' => $reservation->serial_number,
                'borrowed_at' => now(),
                'expected_return_at' => $reservation->requested_end_date,
                'status' => 'active',
            ]);

            $equipment->update(['status' => 'borrowed']);
        });

        return redirect()->route('loans.index')->with('success', 'Empréstimo registado a partir da reserva.');
    }

    public function create(Request $request)
    {
        $equipment = Equipment::where('status', 'available')->get();
        $selectedSerialNumber = $request->get('serial_number');

        return view('reservations.create', compact('equipment', 'selectedSerialNumber'));
    }

    public function store(ReservationRequest $request)
    {
        // Apenas os campos do formulário; o dono e o estado são definidos aqui
        $validated = $request->safe()->only(['serial_number', 'requested_start_date', 'requested_end_date', 'notes']);
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reserva efetuada com sucesso.');
    }
}

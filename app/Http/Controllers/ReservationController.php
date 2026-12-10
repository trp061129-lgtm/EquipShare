<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Services\EquipmentService;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function __construct(
        private EquipmentService $equipmentService,
        private LoanService $loanService,
    ) {
    }

    public function index()
    {
        $user = auth()->user();

        // Se for admin, vê todas. Se for utilizador comum, vê apenas as suas.
        if ($user->isAdmin()) {
            $reservations = Reservation::with(['user', 'equipment', 'loan'])->latest()->paginate(15);
        } else {
            $reservations = Reservation::with(['equipment', 'loan'])
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(15);

            // Área pessoal (RF15): empréstimos, alertas de devolução e histórico do próprio utilizador
            return view('reservations.index', array_merge(compact('reservations'), $this->myLoans($user->id)));
        }

        return view('reservations.index', compact('reservations'));
    }

    /**
     * Empréstimos do utilizador para a página "As minhas reservas":
     * por devolver (os mais urgentes primeiro), alertas e histórico dos devolvidos.
     */
    private function myLoans(int $userId): array
    {
        $openLoans = Loan::with('equipment')
            ->where('user_id', $userId)
            ->whereIn('status', ['active', 'overdue'])
            ->orderBy('expected_return_at')
            ->get();

        // Alertas: em atraso, ou a entregar nas próximas 48 horas
        $overdueLoans = $openLoans->filter(fn (Loan $loan) => $loan->status === 'overdue' || $loan->expected_return_at->isPast());
        $dueSoonLoans = $openLoans->diff($overdueLoans)
            ->filter(fn (Loan $loan) => $loan->expected_return_at->lte(now()->addHours(48)));

        $pastLoans = Loan::with(['equipment', 'devolution'])
            ->where('user_id', $userId)
            ->where('status', 'returned')
            ->latest('borrowed_at')
            ->take(10)
            ->get();

        // Números do resumo no topo da página
        $pendingCount = Reservation::where('user_id', $userId)->where('status', 'pending')->count();
        $toPickUpCount = Reservation::where('user_id', $userId)->where('status', 'approved')
            ->whereDoesntHave('loan')->where('requested_end_date', '>=', now())->count();

        return compact('openLoans', 'overdueLoans', 'dueSoonLoans', 'pastLoans', 'pendingCount', 'toPickUpCount');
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

        // Só se rejeitam pedidos ainda por decidir
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Só é possível rejeitar reservas pendentes.');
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

        // O serviço verifica se o equipamento está livre e atualiza o seu estado
        try {
            $this->loanService->createLoan([
                'reservation_id' => $reservation->id,
                'user_id' => $reservation->user_id,
                'serial_number' => $reservation->serial_number,
                'borrowed_at' => now(),
                'expected_return_at' => $reservation->requested_end_date,
            ]);
        } catch (ValidationException $e) {
            return back()->with('error', 'Não foi possível registar o levantamento: ' . collect($e->errors())->flatten()->first());
        }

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

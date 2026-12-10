<?php

namespace App\Services;

use App\Models\Devolution;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Unavailability;
use App\Notifications\ReturnReminder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Regras de negócio dos empréstimos e devoluções, usadas pela web e pela API.
 * Cada operação corre numa transação e no fim recalcula o estado do equipamento,
 * para os estados nunca ficarem incoerentes.
 */
class LoanService
{
    public function __construct(private EquipmentService $equipmentService)
    {
    }

    /**
     * Regista um empréstimo, se o equipamento estiver livre nesse período.
     *
     * @throws ValidationException
     */
    public function createLoan(array $data): Loan
    {
        return DB::transaction(function () use ($data) {
            // Bloqueia o equipamento para dois pedidos ao mesmo tempo não o emprestarem duas vezes
            $equipment = Equipment::where('serial_number', $data['serial_number'])->lockForUpdate()->firstOrFail();

            $this->ensureAvailable($equipment, $data);

            $loan = Loan::create([
                'reservation_id' => $data['reservation_id'] ?? null,
                'user_id' => $data['user_id'],
                'serial_number' => $equipment->serial_number,
                'borrowed_at' => $data['borrowed_at'],
                'expected_return_at' => $data['expected_return_at'],
                'status' => 'active',
            ]);

            $this->equipmentService->refreshStatus($equipment);

            return $loan;
        });
    }

    /**
     * Altera a data prevista de entrega e/ou o estado (ativo/em atraso).
     * Marcar como devolvido faz-se registando uma devolução.
     */
    public function updateLoan(Loan $loan, array $data): Loan
    {
        if ($loan->status === 'returned') {
            throw ValidationException::withMessages([
                'status' => 'Um empréstimo devolvido não pode ser alterado. Para o reabrir, apague a devolução.',
            ]);
        }

        DB::transaction(function () use ($loan, $data) {
            $loan->fill(array_intersect_key($data, array_flip(['expected_return_at', 'status'])));

            // Com uma nova data de entrega, os avisos de devolução voltam a ser enviados
            if ($loan->isDirty('expected_return_at')) {
                $loan->forceFill(['reminder_sent_at' => null, 'overdue_notified_at' => null]);
            }

            $loan->save();
            $this->equipmentService->refreshStatus($loan->equipment);
        });

        return $loan->fresh();
    }

    public function deleteLoan(Loan $loan): void
    {
        DB::transaction(function () use ($loan) {
            $equipment = $loan->equipment;
            $loan->delete();
            $this->equipmentService->refreshStatus($equipment);
        });
    }

    /**
     * Regista a devolução de um empréstimo ainda em aberto.
     * Se o equipamento voltar danificado ou a precisar de manutenção,
     * cria uma indisponibilidade sem data de fim (o gestor fecha-a depois).
     *
     * @throws ValidationException
     */
    public function registerDevolution(Loan $loan, array $data, ?int $receivedBy): Devolution
    {
        return DB::transaction(function () use ($loan, $data, $receivedBy) {
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if (!in_array($loan->status, ['active', 'overdue'])) {
                throw ValidationException::withMessages([
                    'loan_id' => 'Este empréstimo já foi devolvido.',
                ]);
            }

            $devolution = Devolution::create([
                'loan_id' => $loan->id,
                'returned_at' => $data['returned_at'],
                'condition_on_return' => $data['condition_on_return'],
                'observations' => $data['observations'] ?? null,
                'received_by_user_id' => $receivedBy,
            ]);

            $loan->update(['status' => 'returned']);

            if ($devolution->condition_on_return !== 'good') {
                Unavailability::create([
                    'serial_number' => $loan->serial_number,
                    'reason' => $devolution->condition_on_return,
                    'description' => $devolution->observations ?: "Registada na devolução #{$devolution->id}.",
                    'start_date' => $devolution->returned_at,
                    'end_date' => null,
                ]);
            }

            $this->equipmentService->refreshStatus($loan->equipment);

            return $devolution;
        });
    }

    /**
     * Apaga uma devolução e volta a abrir o empréstimo (ativo, ou em atraso se já passou a data).
     */
    public function deleteDevolution(Devolution $devolution): void
    {
        DB::transaction(function () use ($devolution) {
            $loan = $devolution->loan;
            $devolution->delete();

            $loan->update([
                'status' => $loan->expected_return_at->isPast() ? 'overdue' : 'active',
            ]);

            $this->equipmentService->refreshStatus($loan->equipment);
        });
    }

    /**
     * Marca como 'overdue' os empréstimos ativos cuja data prevista de entrega já passou.
     * Corre automaticamente pelo scheduler (comando loans:mark-overdue).
     * O equipamento continua 'borrowed', por isso não é preciso recalcular o seu estado.
     *
     * @return int número de empréstimos marcados
     */
    public function markOverdueLoans(): int
    {
        return Loan::where('status', 'active')
            ->where('expected_return_at', '<', now())
            ->update(['status' => 'overdue']);
    }

    /**
     * Envia por email os avisos de devolução (corre pelo scheduler, comando loans:send-reminders):
     * - empréstimos ativos cuja entrega é nas próximas 24 horas;
     * - empréstimos em atraso.
     * Cada aviso é enviado uma única vez por empréstimo.
     *
     * @return array{due: int, overdue: int} número de avisos enviados de cada tipo
     */
    public function sendReturnReminders(): array
    {
        $now = now();
        $sent = ['due' => 0, 'overdue' => 0];

        $dueSoon = Loan::with(['user', 'equipment'])
            ->where('status', 'active')
            ->whereNull('reminder_sent_at')
            ->whereBetween('expected_return_at', [$now, $now->copy()->addDay()])
            ->get();

        foreach ($dueSoon as $loan) {
            $loan->user?->notify(new ReturnReminder($loan, ReturnReminder::DUE));
            $loan->forceFill(['reminder_sent_at' => $now])->save();
            $sent['due']++;
        }

        $overdue = Loan::with(['user', 'equipment'])
            ->where('status', 'overdue')
            ->whereNull('overdue_notified_at')
            ->get();

        foreach ($overdue as $loan) {
            $loan->user?->notify(new ReturnReminder($loan, ReturnReminder::OVERDUE));
            $loan->forceFill(['overdue_notified_at' => $now])->save();
            $sent['overdue']++;
        }

        return $sent;
    }

    /**
     * @throws ValidationException
     */
    private function ensureAvailable(Equipment $equipment, array $data): void
    {
        $fail = fn (string $message) => throw ValidationException::withMessages(['serial_number' => $message]);

        if ($equipment->status === 'unavailable') {
            $fail('O equipamento está marcado como indisponível.');
        }

        // Um empréstimo ainda não devolvido ocupa o equipamento, seja qual for a data prevista
        $openLoan = Loan::where('serial_number', $equipment->serial_number)
            ->whereIn('status', ['active', 'overdue'])
            ->exists();

        if ($openLoan) {
            $fail('O equipamento ainda não foi devolvido do empréstimo anterior.');
        }

        // Reservas aprovadas de outras pessoas e indisponibilidades no mesmo período
        $conflict = $this->equipmentService->findConflict(
            $equipment->serial_number,
            Carbon::parse($data['borrowed_at']),
            Carbon::parse($data['expected_return_at']),
            $data['reservation_id'] ?? null
        );

        if ($conflict) {
            $fail($conflict);
        }
    }
}

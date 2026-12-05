<?php

namespace Database\Seeders;

use App\Models\Devolution;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Unavailability;
use App\Models\User;
use App\Services\EquipmentService;
use Illuminate\Database\Seeder;

class DevolutionSeeder extends Seeder
{
    /**
     * Cria empréstimos já concluídos (histórico) com a respetiva devolução,
     * reutilizando os utilizadores e equipamentos que já existem.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $users = User::where('role', 'user')->get();
        $equipments = Equipment::where('status', 'available')->inRandomOrder()->take(5)->get();

        foreach ($equipments as $equipment) {
            $borrowedAt = fake()->dateTimeBetween('-2 months', '-2 weeks');
            $expectedReturn = (clone $borrowedAt)->modify('+' . fake()->numberBetween(2, 7) . ' days');
            $returnedAt = (clone $expectedReturn)->modify('-' . fake()->numberBetween(0, 1) . ' days');

            $loan = Loan::factory()->create([
                'user_id' => $users->random()->id,
                'serial_number' => $equipment->serial_number,
                'borrowed_at' => $borrowedAt,
                'expected_return_at' => $expectedReturn,
                'status' => 'returned',
            ]);

            $devolution = Devolution::factory()->create([
                'loan_id' => $loan->id,
                'returned_at' => $returnedAt,
                'received_by_user_id' => $admin->id,
            ]);

            // Mesma regra do LoanService: se não voltou em bom estado, abre uma indisponibilidade
            if ($devolution->condition_on_return !== 'good') {
                Unavailability::create([
                    'serial_number' => $equipment->serial_number,
                    'reason' => $devolution->condition_on_return,
                    'description' => "Registada na devolução #{$devolution->id}.",
                    'start_date' => $returnedAt,
                    'end_date' => null,
                ]);
                app(EquipmentService::class)->refreshStatus($equipment);
            }
        }
    }
}

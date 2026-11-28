<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $equipments = Equipment::where('status', 'available')->take(5)->get();

        foreach ($equipments as $equipment) {
            Loan::factory()->create([
                'user_id' => $users->random()->id,
                'serial_number' => $equipment->serial_number,
                'status' => 'active',
            ]);

            // Atualiza o equipamento para "borrowed"
            $equipment->update(['status' => 'borrowed']);
        }
    }
}

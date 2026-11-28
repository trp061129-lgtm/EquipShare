<?php

namespace Database\Seeders;

use App\Models\Devolution;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DevolutionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $loans = Loan::factory(5)->create(['status' => 'returned']);

        foreach ($loans as $loan) {
            Devolution::factory()->create([
                'loan_id' => $loan->id,
                'received_by_user_id' => $admin->id,
            ]);
        }
    }
}

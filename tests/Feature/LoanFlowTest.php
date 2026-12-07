<?php

namespace Tests\Feature;

use App\Models\Devolution;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Unavailability;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Empréstimos e devoluções mantêm o estado do equipamento coerente.
 */
class LoanFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user = User::factory()->create();
        $this->equipment = Equipment::factory()->create(['status' => 'available']);
    }

    private function loanPayload(array $overrides = []): array
    {
        return array_merge([
            'user_id' => $this->user->id,
            'serial_number' => $this->equipment->serial_number,
            'borrowed_at' => now()->format('Y-m-d H:i'),
            'expected_return_at' => now()->addDays(3)->format('Y-m-d H:i'),
        ], $overrides);
    }

    private function createLoan(): Loan
    {
        $this->actingAs($this->admin)->post('/loans', $this->loanPayload())->assertRedirect('/loans');
        return Loan::latest('id')->first();
    }

    private function returnLoan(Loan $loan, string $condition = 'good')
    {
        return $this->actingAs($this->admin)->post('/devolutions', [
            'loan_id' => $loan->id,
            'returned_at' => now()->format('Y-m-d H:i'),
            'condition_on_return' => $condition,
        ]);
    }

    public function test_creating_a_loan_marks_the_equipment_as_borrowed(): void
    {
        $this->createLoan();

        $this->assertSame('borrowed', $this->equipment->fresh()->status);
    }

    public function test_the_same_equipment_cannot_be_lent_twice(): void
    {
        $this->createLoan();

        $this->actingAs($this->admin)->post('/loans', $this->loanPayload())->assertSessionHasErrors('serial_number');
        $this->assertSame(1, Loan::count());
    }

    public function test_a_loan_cannot_overlap_an_approved_reservation_of_someone_else(): void
    {
        $this->equipment->reservations()->create([
            'user_id' => User::factory()->create()->id,
            'requested_start_date' => now()->addDay(),
            'requested_end_date' => now()->addDays(2),
            'status' => 'approved',
        ]);

        $this->actingAs($this->admin)->post('/loans', $this->loanPayload())->assertSessionHasErrors('serial_number');
    }

    public function test_returning_in_good_condition_frees_the_equipment(): void
    {
        $loan = $this->createLoan();

        $this->returnLoan($loan)->assertRedirect('/devolutions');

        $this->assertSame('returned', $loan->fresh()->status);
        $this->assertSame('available', $this->equipment->fresh()->status);
        $this->assertSame(0, Unavailability::count());
    }

    public function test_returning_damaged_opens_an_unavailability(): void
    {
        $loan = $this->createLoan();

        $this->returnLoan($loan, 'damaged');

        $this->assertSame('maintenance', $this->equipment->fresh()->status);
        $unavailability = Unavailability::first();
        $this->assertSame('damaged', $unavailability->reason);
        $this->assertNull($unavailability->end_date);
    }

    public function test_a_loan_cannot_be_returned_twice(): void
    {
        $loan = $this->createLoan();
        $this->returnLoan($loan);

        $this->returnLoan($loan)->assertSessionHasErrors('loan_id');
        $this->assertSame(1, Devolution::count());
    }

    public function test_overdue_loans_can_be_returned(): void
    {
        $loan = $this->createLoan();
        $loan->update(['status' => 'overdue']);

        $this->actingAs($this->admin)->get('/devolutions/create')->assertSee('value="' . $loan->id . '"', false);
        $this->returnLoan($loan)->assertSessionHasNoErrors();
    }

    public function test_deleting_an_open_loan_frees_the_equipment(): void
    {
        $loan = $this->createLoan();

        $this->actingAs($this->admin)->post("/loans/{$loan->id}/destroy");

        $this->assertSame('available', $this->equipment->fresh()->status);
    }

    public function test_a_loan_cannot_be_marked_as_returned_by_editing_it(): void
    {
        $loan = $this->createLoan();

        $this->actingAs($this->admin)->post("/loans/{$loan->id}/update", [
            'expected_return_at' => now()->addDays(5)->format('Y-m-d H:i'),
            'status' => 'returned',
        ])->assertSessionHasErrors('status');

        $this->assertSame('active', $loan->fresh()->status);
    }

    public function test_deleting_a_devolution_reopens_the_loan(): void
    {
        $loan = $this->createLoan();
        $this->returnLoan($loan);

        $this->actingAs($this->admin)->delete('/devolutions/' . Devolution::first()->id);

        $this->assertSame('active', $loan->fresh()->status);
        $this->assertSame('borrowed', $this->equipment->fresh()->status);
    }

    public function test_the_scheduled_command_marks_late_loans_as_overdue(): void
    {
        $late = $this->createLoan();
        $late->update(['expected_return_at' => now()->subHour()]);

        $onTime = Loan::factory()->create([
            'status' => 'active',
            'borrowed_at' => now(),
            'expected_return_at' => now()->addDay(),
        ]);

        $returned = Loan::factory()->create([
            'status' => 'returned',
            'borrowed_at' => now()->subDays(3),
            'expected_return_at' => now()->subDay(),
        ]);

        $this->artisan('loans:mark-overdue')->assertSuccessful();

        $this->assertSame('overdue', $late->fresh()->status);
        $this->assertSame('active', $onTime->fresh()->status);
        $this->assertSame('returned', $returned->fresh()->status);
        // O equipamento continua emprestado
        $this->assertSame('borrowed', $this->equipment->fresh()->status);
    }

    public function test_managers_can_register_devolutions(): void
    {
        $loan = $this->createLoan();
        $manager = User::factory()->create(['role' => 'manager']);

        $this->actingAs($manager)->post('/devolutions', [
            'loan_id' => $loan->id,
            'returned_at' => now()->format('Y-m-d H:i'),
            'condition_on_return' => 'good',
        ])->assertRedirect('/devolutions');

        $this->assertSame($manager->id, Devolution::first()->received_by_user_id);
    }
}

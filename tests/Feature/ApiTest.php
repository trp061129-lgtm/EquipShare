<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Permissões e regras de negócio da API REST.
 */
class ApiTest extends TestCase
{
    use RefreshDatabase;

    private Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->equipment = Equipment::factory()->create(['status' => 'available']);
    }

    private function as(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        Sanctum::actingAs($user);
        return $user;
    }

    public function test_the_catalog_is_public(): void
    {
        $this->getJson('/api/equipment')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_protected_routes_need_a_token(): void
    {
        $this->getJson('/api/reservations')->assertUnauthorized();
    }

    public function test_regular_users_cannot_manage_the_catalog_loans_or_users(): void
    {
        $this->as('user');

        $this->postJson('/api/equipment', ['name' => 'X', 'serial_number' => 'X-1', 'status' => 'available'])->assertForbidden();
        $this->getJson('/api/loans')->assertForbidden();
        $this->getJson('/api/users')->assertForbidden();
        $this->getJson('/api/devolutions')->assertForbidden();
    }

    public function test_managers_reach_devolutions_but_not_loans(): void
    {
        $this->as('manager');

        $this->getJson('/api/devolutions')->assertOk();
        $this->getJson('/api/unavailabilities')->assertOk();
        $this->getJson('/api/loans')->assertForbidden();
    }

    public function test_a_user_reservation_is_always_pending_and_their_own(): void
    {
        $user = $this->as('user');

        $this->postJson('/api/reservations', [
            'serial_number' => $this->equipment->serial_number,
            'requested_start_date' => now()->addDay()->toDateTimeString(),
            'requested_end_date' => now()->addDays(2)->toDateTimeString(),
            'status' => 'approved',
            'user_id' => User::factory()->create()->id,
        ])->assertCreated()->assertJsonPath('data.status', 'pending')->assertJsonPath('data.user_id', $user->id);
    }

    public function test_users_cannot_see_other_peoples_reservations(): void
    {
        $this->as('user');
        $reservation = Reservation::factory()->create([
            'user_id' => User::factory()->create()->id,
            'serial_number' => $this->equipment->serial_number,
        ]);

        $this->getJson("/api/reservations/{$reservation->id}")->assertForbidden();
        $this->getJson('/api/reservations')->assertJsonCount(0, 'data');
    }

    public function test_api_loans_and_devolutions_follow_the_same_rules_as_the_web(): void
    {
        $this->as('admin');
        $payload = [
            'user_id' => User::factory()->create()->id,
            'serial_number' => $this->equipment->serial_number,
            'borrowed_at' => now()->toDateTimeString(),
            'expected_return_at' => now()->addDays(3)->toDateTimeString(),
        ];

        $loanId = $this->postJson('/api/loans', $payload)->assertCreated()->json('data.id');
        $this->assertSame('borrowed', $this->equipment->fresh()->status);

        $this->postJson('/api/loans', $payload)->assertUnprocessable()->assertJsonValidationErrors('serial_number');

        $devolution = [
            'loan_id' => $loanId,
            'returned_at' => now()->toDateTimeString(),
            'condition_on_return' => 'good',
        ];
        $this->postJson('/api/devolutions', $devolution)->assertCreated();
        $this->postJson('/api/devolutions', $devolution)->assertUnprocessable();

        $this->assertSame('returned', Loan::find($loanId)->status);
        $this->assertSame('available', $this->equipment->fresh()->status);
    }

    public function test_the_serial_number_cannot_be_changed_through_the_api(): void
    {
        $this->as('admin');

        $this->putJson("/api/equipment/{$this->equipment->id}", [
            'name' => 'Novo nome',
            'serial_number' => 'OUTRO-1',
            'status' => 'available',
        ])->assertUnprocessable()->assertJsonValidationErrors('serial_number');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pedido, aprovação, rejeição, cancelamento e levantamento de reservas.
 */
class ReservationFlowTest extends TestCase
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

    private function request(int $fromDays, int $toDays, ?User $as = null)
    {
        return $this->actingAs($as ?? $this->user)->post('/reservations', [
            'serial_number' => $this->equipment->serial_number,
            'requested_start_date' => now()->addDays($fromDays)->format('Y-m-d H:i'),
            'requested_end_date' => now()->addDays($toDays)->format('Y-m-d H:i'),
        ]);
    }

    private function approved(): Reservation
    {
        $this->request(2, 4);
        $reservation = Reservation::first();
        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/accepted");
        return $reservation->fresh();
    }

    public function test_a_request_is_created_as_pending_for_the_authenticated_user(): void
    {
        $this->request(2, 4)->assertRedirect('/reservations');

        $reservation = Reservation::first();
        $this->assertSame('pending', $reservation->status);
        $this->assertSame($this->user->id, $reservation->user_id);
    }

    public function test_dates_in_the_past_or_reversed_are_rejected(): void
    {
        $this->request(-2, 1)->assertSessionHasErrors('requested_start_date');
        $this->request(4, 2)->assertSessionHasErrors('requested_end_date');
    }

    public function test_a_request_overlapping_an_approved_reservation_is_rejected(): void
    {
        $this->approved();

        $this->request(3, 5, User::factory()->create())->assertSessionHasErrors('requested_start_date');
        $this->assertSame(1, Reservation::count());
    }

    public function test_pending_requests_do_not_block_dates(): void
    {
        $this->request(2, 4);

        $this->request(3, 5, User::factory()->create())->assertSessionHasNoErrors();
    }

    public function test_approval_is_refused_when_the_dates_are_already_taken(): void
    {
        $this->request(2, 4);
        $this->request(3, 5, User::factory()->create());
        [$first, $second] = Reservation::orderBy('id')->get();

        $this->actingAs($this->admin)->post("/reservations/{$first->id}/accepted");
        $this->actingAs($this->admin)->post("/reservations/{$second->id}/accepted")->assertSessionHas('error');

        $this->assertSame('pending', $second->fresh()->status);
    }

    public function test_only_pending_reservations_can_be_rejected(): void
    {
        $reservation = $this->approved();

        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/rejected")->assertSessionHas('error');
        $this->assertSame('approved', $reservation->fresh()->status);
    }

    public function test_an_approved_reservation_can_be_canceled(): void
    {
        $reservation = $this->approved();

        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/canceled");
        $this->assertSame('canceled', $reservation->fresh()->status);
    }

    public function test_converting_an_approved_reservation_creates_the_loan(): void
    {
        $reservation = $this->approved();

        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/loan")->assertRedirect('/loans');

        $loan = Loan::first();
        $this->assertSame($reservation->id, $loan->reservation_id);
        $this->assertSame($this->user->id, $loan->user_id);
        $this->assertSame('borrowed', $this->equipment->fresh()->status);
    }

    public function test_conversion_is_refused_while_the_equipment_is_still_lent(): void
    {
        $reservation = $this->approved();
        Loan::factory()->create([
            'user_id' => User::factory()->create()->id,
            'serial_number' => $this->equipment->serial_number,
            'borrowed_at' => now()->subDays(5),
            'expected_return_at' => now()->subDay(),
            'status' => 'overdue',
        ]);

        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/loan")->assertSessionHas('error');
        $this->assertSame(1, Loan::count());
    }

    public function test_a_converted_reservation_cannot_be_canceled(): void
    {
        $reservation = $this->approved();
        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/loan");

        $this->actingAs($this->admin)->post("/reservations/{$reservation->id}/canceled")->assertSessionHas('error');
        $this->assertSame('approved', $reservation->fresh()->status);
    }

    public function test_users_only_see_their_own_reservations(): void
    {
        $this->request(2, 4);
        $other = User::factory()->create(['name' => 'Outra Pessoa Qualquer']);
        $this->request(10, 12, $other);

        $this->actingAs($this->user)->get('/reservations')->assertDontSee('Outra Pessoa Qualquer');
        $this->assertSame(1, Reservation::where('user_id', $this->user->id)->count());
    }
}

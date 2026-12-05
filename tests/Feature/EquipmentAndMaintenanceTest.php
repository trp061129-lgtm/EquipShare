<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\Unavailability;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Catálogo, edição de equipamentos e indisponibilidades.
 */
class EquipmentAndMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->equipment = Equipment::factory()->create(['status' => 'available']);
    }

    private function lend(): void
    {
        Loan::factory()->create([
            'user_id' => User::factory()->create()->id,
            'serial_number' => $this->equipment->serial_number,
            'borrowed_at' => now()->subDay(),
            'expected_return_at' => now()->addDays(3),
            'status' => 'active',
        ]);
        $this->equipment->update(['status' => 'borrowed']);
    }

    private function update(array $data)
    {
        return $this->actingAs($this->admin)->put("/equipment/{$this->equipment->id}", array_merge([
            'name' => $this->equipment->name,
            'serial_number' => $this->equipment->serial_number,
            'status' => 'available',
        ], $data));
    }

    public function test_visitors_can_search_the_catalog(): void
    {
        $this->get('/equipment?search=' . urlencode($this->equipment->serial_number))
            ->assertOk()
            ->assertSee($this->equipment->name);
    }

    public function test_the_serial_number_cannot_be_changed(): void
    {
        Reservation::factory()->create([
            'user_id' => User::factory()->create()->id,
            'serial_number' => $this->equipment->serial_number,
        ]);

        $this->update(['serial_number' => 'OUTRO-123'])->assertSessionHasErrors('serial_number');
        $this->assertSame($this->equipment->serial_number, $this->equipment->fresh()->serial_number);
    }

    public function test_editing_a_lent_equipment_keeps_it_borrowed(): void
    {
        $this->lend();

        $this->update(['name' => 'Nome Novo'])->assertRedirect('/equipment');

        $this->assertSame('Nome Novo', $this->equipment->fresh()->name);
        $this->assertSame('borrowed', $this->equipment->fresh()->status);
    }

    public function test_a_current_unavailability_puts_the_equipment_in_maintenance(): void
    {
        $this->actingAs($this->admin)->post('/unavailabilities', [
            'serial_number' => $this->equipment->serial_number,
            'reason' => 'maintenance',
            'start_date' => now()->subHour()->format('Y-m-d H:i'),
        ]);

        $this->assertSame('maintenance', $this->equipment->fresh()->status);
    }

    public function test_a_future_unavailability_does_not_change_the_status_yet(): void
    {
        $this->actingAs($this->admin)->post('/unavailabilities', [
            'serial_number' => $this->equipment->serial_number,
            'reason' => 'maintenance',
            'start_date' => now()->addMonth()->format('Y-m-d H:i'),
        ]);

        $this->assertSame('available', $this->equipment->fresh()->status);
    }

    public function test_removing_an_unavailability_keeps_a_lent_equipment_borrowed(): void
    {
        $this->lend();
        $unavailability = Unavailability::factory()->create([
            'serial_number' => $this->equipment->serial_number,
            'start_date' => now()->addWeek(),
            'end_date' => null,
        ]);

        $this->actingAs($this->admin)->delete("/unavailabilities/{$unavailability->id}");

        $this->assertSame('borrowed', $this->equipment->fresh()->status);
    }

    public function test_closing_an_unavailability_makes_the_equipment_available(): void
    {
        $unavailability = Unavailability::factory()->create([
            'serial_number' => $this->equipment->serial_number,
            'reason' => 'damaged',
            'start_date' => now()->subDays(2),
            'end_date' => null,
        ]);
        $this->equipment->update(['status' => 'maintenance']);

        $this->actingAs($this->admin)->put("/unavailabilities/{$unavailability->id}", [
            'reason' => 'damaged',
            'start_date' => now()->subDays(2)->format('Y-m-d H:i'),
            'end_date' => now()->subMinute()->format('Y-m-d H:i'),
        ]);

        $this->assertSame('available', $this->equipment->fresh()->status);
    }
}

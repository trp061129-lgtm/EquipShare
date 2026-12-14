<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use App\Notifications\ReturnReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Alertas de devolução (RF15): avisos por email e secções pessoais em "As minhas reservas".
 */
class ReturnReminderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->equipment = Equipment::factory()->create(['status' => 'borrowed']);
    }

    private function loan(array $attributes): Loan
    {
        return Loan::factory()->create(array_merge([
            'user_id' => $this->user->id,
            'serial_number' => $this->equipment->serial_number,
            'borrowed_at' => now()->subDays(2),
            'status' => 'active',
        ], $attributes));
    }

    public function test_a_reminder_is_sent_once_when_the_return_is_within_24_hours(): void
    {
        Notification::fake();
        $loan = $this->loan(['expected_return_at' => now()->addHours(10)]);

        $this->artisan('loans:send-reminders')->assertSuccessful();
        $this->artisan('loans:send-reminders')->assertSuccessful();

        Notification::assertSentToTimes($this->user, ReturnReminder::class, 1);
        Notification::assertSentTo($this->user, ReturnReminder::class, fn ($n) => $n->type === ReturnReminder::DUE);
        $this->assertNotNull($loan->fresh()->reminder_sent_at);
    }

    public function test_no_reminder_is_sent_for_distant_or_returned_loans(): void
    {
        Notification::fake();
        $this->loan(['expected_return_at' => now()->addDays(5)]);
        $this->loan(['expected_return_at' => now()->subDay(), 'status' => 'returned']);

        $this->artisan('loans:send-reminders')->assertSuccessful();

        Notification::assertNothingSent();
    }

    public function test_overdue_loans_get_an_overdue_notice_once(): void
    {
        Notification::fake();
        $loan = $this->loan(['expected_return_at' => now()->subHours(2)]);

        $this->artisan('loans:mark-overdue')->assertSuccessful();
        $this->artisan('loans:send-reminders')->assertSuccessful();
        $this->artisan('loans:send-reminders')->assertSuccessful();

        Notification::assertSentToTimes($this->user, ReturnReminder::class, 1);
        Notification::assertSentTo($this->user, ReturnReminder::class, fn ($n) => $n->type === ReturnReminder::OVERDUE);
        $this->assertNotNull($loan->fresh()->overdue_notified_at);
    }

    public function test_changing_the_return_date_allows_a_new_reminder(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $loan = $this->loan(['expected_return_at' => now()->addHours(10), 'reminder_sent_at' => now()]);

        $this->actingAs($admin)->post('/loans/' . $loan->id . '/update', [
            'expected_return_at' => now()->addDays(3)->format('Y-m-d H:i'),
            'status' => 'active',
        ]);

        $this->assertNull($loan->fresh()->reminder_sent_at);
    }

    public function test_the_reminder_email_names_the_equipment_and_the_deadline(): void
    {
        $loan = $this->loan(['expected_return_at' => now()->addHours(10)]);

        $mail = (new ReturnReminder($loan, ReturnReminder::DUE))->toMail($this->user);

        $this->assertStringContainsString('Devolução amanhã', $mail->subject);
        $this->assertStringContainsString($this->equipment->name, implode(' ', $mail->introLines));
    }

    public function test_my_reservations_page_shows_loans_alerts_and_only_the_users_own_records(): void
    {
        $this->loan(['expected_return_at' => now()->subHour(), 'status' => 'overdue']);
        // Nome fora do catálogo: a factory escolhe nomes ao acaso e podia repetir o de outro equipamento
        $other = Equipment::factory()->create(['name' => 'Equipamento de outro utilizador']);
        Loan::factory()->create([
            'user_id' => User::factory()->create()->id,
            'serial_number' => $other->serial_number,
            'status' => 'active',
            'borrowed_at' => now(),
            'expected_return_at' => now()->addHours(5),
        ]);
        $reserved = Equipment::factory()->create();
        Reservation::factory()->create([
            'user_id' => $this->user->id,
            'serial_number' => $reserved->serial_number,
            'status' => 'pending',
            'requested_start_date' => now()->addDays(2),
            'requested_end_date' => now()->addDays(4),
        ]);

        $this->actingAs($this->user)->get('/reservations')
            ->assertOk()
            ->assertSee('Devolução em atraso')
            ->assertSee($this->equipment->name)
            ->assertSee($reserved->name)
            ->assertDontSee($other->name);
    }

    public function test_admins_do_not_see_the_personal_loan_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/reservations')
            ->assertOk()
            ->assertDontSee('Equipamentos que tem consigo');
    }
}

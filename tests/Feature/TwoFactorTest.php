<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\TwoFactorCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Verificação em dois passos por código de email (web e API).
 */
class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->user = User::factory()->create([
            'password' => bcrypt('password'),
            'two_factor_enabled' => true,
        ]);
    }

    /** Último código enviado por email ao utilizador. */
    private function lastCode(): string
    {
        $code = null;
        Notification::assertSentTo($this->user, TwoFactorCode::class, function (TwoFactorCode $notification) use (&$code) {
            $code = (fn () => $this->code)->call($notification);
            return true;
        });

        return $code;
    }

    public function test_login_without_two_factor_goes_straight_in(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        Notification::assertNothingSent();
    }

    public function test_login_asks_for_the_code_before_opening_the_session(): void
    {
        $this->post('/login', ['email' => $this->user->email, 'password' => 'password'])
            ->assertRedirect('/two-factor');

        $this->assertGuest();
        Notification::assertSentTo($this->user, TwoFactorCode::class);
    }

    public function test_a_wrong_code_is_refused(): void
    {
        $this->post('/login', ['email' => $this->user->email, 'password' => 'password']);

        $this->post('/two-factor', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_the_right_code_opens_the_session_only_once(): void
    {
        $this->post('/login', ['email' => $this->user->email, 'password' => 'password']);
        $code = $this->lastCode();

        $this->post('/two-factor', ['code' => $code])->assertRedirect('/');
        $this->assertAuthenticatedAs($this->user);
        $this->assertNull($this->user->fresh()->two_factor_code);
    }

    public function test_an_expired_code_is_refused(): void
    {
        $this->post('/login', ['email' => $this->user->email, 'password' => 'password']);
        $code = $this->lastCode();

        $this->travel(11)->minutes();

        $this->post('/two-factor', ['code' => $code])->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_the_code_page_needs_a_password_step_first(): void
    {
        $this->get('/two-factor')->assertRedirect('/login');
    }

    public function test_api_login_asks_for_the_code_and_then_returns_a_token(): void
    {
        $this->postJson('/api/login', ['email' => $this->user->email, 'password' => 'password'])
            ->assertStatus(202)
            ->assertJson(['two_factor_required' => true]);

        $this->postJson('/api/login', ['email' => $this->user->email, 'password' => 'password', 'code' => $this->lastCode()])
            ->assertOk()
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_users_can_turn_two_factor_off_in_their_profile(): void
    {
        $this->actingAs($this->user)->put("/users/{$this->user->id}", [
            'name' => $this->user->name,
            'email' => $this->user->email,
            'two_factor_enabled' => '0',
        ])->assertRedirect('/');

        $this->assertFalse($this->user->fresh()->two_factor_enabled);
    }
}

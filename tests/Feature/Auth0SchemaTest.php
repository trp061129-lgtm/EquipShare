<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Auth0SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_have_auth0_id_and_no_password_or_two_factor_columns(): void
    {
        $this->assertTrue(Schema::hasColumn('users', 'auth0_id'));

        foreach (['password', 'two_factor_enabled', 'two_factor_code', 'two_factor_expires_at'] as $column) {
            $this->assertFalse(Schema::hasColumn('users', $column), "A coluna {$column} devia ter saído.");
        }
    }

    public function test_auth0_id_is_unique(): void
    {
        User::factory()->create(['auth0_id' => 'google-oauth2|123']);

        $this->expectException(\Illuminate\Database\QueryException::class);
        User::factory()->create(['auth0_id' => 'google-oauth2|123']);
    }

    public function test_create_user_stores_lowercase_email_and_the_given_role(): void
    {
        $user = app(UserService::class)->createUser(['name' => 'Ana Silva', 'email' => 'Ana.Silva@UAC.pt'], 'manager');

        $this->assertSame('ana.silva@uac.pt', $user->email);
        $this->assertSame('manager', $user->role);
        $this->assertNull($user->auth0_id);
    }

    public function test_create_user_defaults_to_the_user_role(): void
    {
        $user = app(UserService::class)->createUser(['name' => 'Rui Melo', 'email' => 'rui@uac.pt']);

        $this->assertSame('user', $user->role);
    }
}

<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Perfis de utilizador (Administrador, Gestor/Técnico, Utilizador), sem base de dados
class UserRoleTest extends TestCase
{
    public static function roles(): array
    {
        return [
            'administrador' => ['admin', 'Administrador', true, false],
            'gestor' => ['manager', 'Gestor/Técnico', false, true],
            'utilizador' => ['user', 'Utilizador', false, false],
        ];
    }

    #[DataProvider('roles')]
    public function test_each_role_has_its_label_and_permissions(string $role, string $label, bool $isAdmin, bool $isManager): void
    {
        $user = new User(['role' => $role]);

        $this->assertSame($label, $user->roleLabel());
        $this->assertSame($isAdmin, $user->isAdmin());
        $this->assertSame($isManager, $user->isManager());
    }

    public function test_an_unknown_role_has_no_extra_permissions(): void
    {
        $user = new User(['role' => 'convidado']);

        $this->assertSame('Utilizador', $user->roleLabel());
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isManager());
    }
}

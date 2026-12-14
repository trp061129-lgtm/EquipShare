<?php

namespace Tests\Unit;

use App\Models\Devolution;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Estado em que um equipamento foi devolvido (sem base de dados)
class DevolutionTest extends TestCase
{
    public static function conditions(): array
    {
        return [
            'bom estado' => ['good', 'Bom estado', 'es-estado es-estado-disponivel'],
            'precisa de manutenção' => ['maintenance', 'Precisa de manutenção', 'es-estado es-estado-pendente'],
            'danificado' => ['damaged', 'Danificado', 'es-estado es-estado-manutencao'],
            'desconhecido' => ['molhado', 'molhado', 'es-estado es-estado-indisponivel'],
        ];
    }

    #[DataProvider('conditions')]
    public function test_each_condition_has_its_label_and_colour(string $condition, string $label, string $class): void
    {
        $devolution = new Devolution(['condition_on_return' => $condition]);

        $this->assertSame($label, $devolution->conditionLabel());
        $this->assertSame($class, $devolution->conditionClass());
    }
}

<?php

namespace Tests\Unit;

use App\Models\Unavailability;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Motivo de uma indisponibilidade (sem base de dados)
class UnavailabilityTest extends TestCase
{
    public static function reasons(): array
    {
        return [
            'manutenção' => ['maintenance', 'Manutenção'],
            'avaria' => ['damaged', 'Avaria'],
            'perdido' => ['lost', 'Perdido'],
            'desconhecido' => ['emprestado a outra unidade', 'emprestado a outra unidade'],
        ];
    }

    #[DataProvider('reasons')]
    public function test_each_reason_has_its_label(string $reason, string $label): void
    {
        $this->assertSame($label, (new Unavailability(['reason' => $reason]))->reasonLabel());
    }
}

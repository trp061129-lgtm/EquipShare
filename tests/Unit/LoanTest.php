<?php

namespace Tests\Unit;

use App\Models\Loan;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Estado de um empréstimo (sem base de dados)
class LoanTest extends TestCase
{
    public static function statuses(): array
    {
        return [
            'a decorrer' => ['active', 'A decorrer', 'es-estado es-estado-emprestado'],
            'em atraso' => ['overdue', 'Em atraso', 'es-estado es-estado-manutencao'],
            'devolvido' => ['returned', 'Devolvido', 'es-estado es-estado-disponivel'],
            'desconhecido' => ['perdido', 'perdido', 'es-estado es-estado-indisponivel'],
        ];
    }

    #[DataProvider('statuses')]
    public function test_each_status_has_its_label_and_colour(string $status, string $label, string $class): void
    {
        $loan = new Loan(['status' => $status]);

        $this->assertSame($label, $loan->statusLabel());
        $this->assertSame($class, $loan->statusClass());
    }
}

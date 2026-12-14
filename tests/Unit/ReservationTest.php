<?php

namespace Tests\Unit;

use App\Models\Loan;
use App\Models\Reservation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Estado de uma reserva (sem base de dados: o empréstimo é posto à mão na relação)
class ReservationTest extends TestCase
{
    private function reservation(string $status, ?Loan $loan = null): Reservation
    {
        return (new Reservation(['status' => $status]))->setRelation('loan', $loan);
    }

    public static function statuses(): array
    {
        return [
            'pendente' => ['pending', 'Pendente', 'es-estado es-estado-pendente'],
            'rejeitada' => ['rejected', 'Rejeitada', 'es-estado es-estado-manutencao'],
            'cancelada' => ['canceled', 'Cancelada', 'es-estado es-estado-indisponivel'],
        ];
    }

    #[DataProvider('statuses')]
    public function test_each_status_has_its_label_and_colour(string $status, string $label, string $class): void
    {
        $this->assertSame($label, $this->reservation($status)->statusLabel());
        $this->assertSame($class, $this->reservation($status)->statusClass());
    }

    public function test_an_approved_reservation_is_approved_until_it_is_picked_up(): void
    {
        $approved = $this->reservation('approved');
        $this->assertSame('Aprovada', $approved->statusLabel());
        $this->assertSame('es-estado es-estado-disponivel', $approved->statusClass());

        $pickedUp = $this->reservation('approved', new Loan(['status' => 'active']));
        $this->assertSame('Levantada', $pickedUp->statusLabel());
        $this->assertSame('es-estado es-estado-emprestado', $pickedUp->statusClass());
    }

    public function test_an_unknown_status_is_shown_as_is(): void
    {
        $this->assertSame('arquivada', $this->reservation('arquivada')->statusLabel());
        $this->assertSame('es-estado es-estado-indisponivel', $this->reservation('arquivada')->statusClass());
    }
}

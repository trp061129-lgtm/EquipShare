<?php

namespace Tests\Unit;

use App\Models\Equipment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Estado e categoria de um equipamento (sem base de dados)
class EquipmentTest extends TestCase
{
    public static function statuses(): array
    {
        return [
            'disponível' => ['available', 'Disponível', 'es-estado es-estado-disponivel'],
            'emprestado' => ['borrowed', 'Emprestado', 'es-estado es-estado-emprestado'],
            'em manutenção' => ['maintenance', 'Em manutenção', 'es-estado es-estado-manutencao'],
            'indisponível' => ['unavailable', 'Indisponível', 'es-estado es-estado-indisponivel'],
        ];
    }

    #[DataProvider('statuses')]
    public function test_each_status_has_its_label_and_colour(string $status, string $label, string $class): void
    {
        $equipment = new Equipment(['status' => $status]);

        $this->assertSame($label, $equipment->statusLabel());
        $this->assertSame($class, $equipment->statusClass());
    }

    public function test_only_available_equipment_counts_as_available(): void
    {
        $this->assertTrue((new Equipment(['status' => 'available']))->isAvailable());

        foreach (['borrowed', 'maintenance', 'unavailable'] as $status) {
            $this->assertFalse((new Equipment(['status' => $status]))->isAvailable(), $status);
        }
    }

    public static function categories(): array
    {
        return [
            ['Audiovisual', 'bi-projector'],
            ['Informática', 'bi-laptop'],
            ['Fotografia e vídeo', 'bi-camera-video'],
            ['Som', 'bi-mic'],
            ['Laboratório', 'bi-eyedropper'],
            ['Trabalho de campo', 'bi-compass'],
        ];
    }

    #[DataProvider('categories')]
    public function test_each_category_has_its_icon(string $category, string $icon): void
    {
        $this->assertSame($icon, Equipment::iconForCategory($category));
        $this->assertSame($icon, (new Equipment(['category' => $category]))->categoryIcon());
    }

    public function test_unknown_or_missing_category_gets_the_generic_icon(): void
    {
        $this->assertSame('bi-box-seam', Equipment::iconForCategory('Outra coisa'));
        $this->assertSame('bi-box-seam', Equipment::iconForCategory(null));
        $this->assertSame('bi-box-seam', (new Equipment())->categoryIcon());
    }
}

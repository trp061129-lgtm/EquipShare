<?php

namespace Tests\Unit;

use App\Models\Equipment;
use Database\Factories\EquipmentFactory;
use PHPUnit\Framework\TestCase;

// Catálogo de equipamentos da UAc usado pela factory e pelos seeders
class EquipmentCatalogueTest extends TestCase
{
    public function test_the_catalogue_has_27_complete_items(): void
    {
        $this->assertCount(27, EquipmentFactory::CATALOGUE);

        foreach (EquipmentFactory::CATALOGUE as $i => $item) {
            foreach (['code', 'category', 'name', 'description'] as $field) {
                $this->assertNotEmpty($item[$field] ?? null, "Item {$i} sem {$field}");
            }
        }
    }

    public function test_item_names_are_unique(): void
    {
        $names = array_column(EquipmentFactory::CATALOGUE, 'name');

        $this->assertSame(count($names), count(array_unique($names)));
    }

    public function test_every_category_has_its_own_icon_and_a_single_serial_code(): void
    {
        $codesByCategory = [];

        foreach (EquipmentFactory::CATALOGUE as $item) {
            $this->assertNotSame('bi-box-seam', Equipment::iconForCategory($item['category']), "Categoria sem ícone: {$item['category']}");
            $codesByCategory[$item['category']][$item['code']] = true;
        }

        foreach ($codesByCategory as $category => $codes) {
            $this->assertCount(1, $codes, "A categoria {$category} usa mais de um código");
        }
    }
}

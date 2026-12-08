<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Fotografia dos equipamentos: enviar, substituir, remover e apagar com o equipamento.
 */
class EquipmentImageTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake(Equipment::imageDisk());
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    // Ficheiro de teste com o tipo de uma imagem JPG (não precisa da extensão GD)
    private function photo(string $name = 'projetor.jpg', int $kilobytes = 300): UploadedFile
    {
        return UploadedFile::fake()->create($name, $kilobytes, 'image/jpeg');
    }

    private function newEquipment(array $extra = [])
    {
        return $this->actingAs($this->admin)->post('/equipment', array_merge([
            'name' => 'Projetor portátil Full HD',
            'serial_number' => 'UAC-AV-900',
            'category' => 'Audiovisual',
            'status' => 'available',
        ], $extra));
    }

    private function updateEquipment(Equipment $equipment, array $extra = [])
    {
        return $this->actingAs($this->admin)->put("/equipment/{$equipment->id}", array_merge([
            'name' => $equipment->name,
            'serial_number' => $equipment->serial_number,
            'status' => 'available',
        ], $extra));
    }

    public function test_an_image_can_be_added_when_creating(): void
    {
        $this->newEquipment(['image' => $this->photo()])->assertRedirect('/equipment');

        $equipment = Equipment::where('serial_number', 'UAC-AV-900')->first();
        $this->assertNotNull($equipment->image);
        Storage::disk(Equipment::imageDisk())->assertExists($equipment->image);
        $this->assertNotNull($equipment->imageUrl());
    }

    public function test_equipment_without_image_still_works(): void
    {
        $this->newEquipment()->assertRedirect('/equipment');

        $this->assertNull(Equipment::where('serial_number', 'UAC-AV-900')->first()->imageUrl());
    }

    public function test_a_new_image_replaces_the_old_one(): void
    {
        $this->newEquipment(['image' => $this->photo('antiga.jpg')]);
        $equipment = Equipment::where('serial_number', 'UAC-AV-900')->first();
        $old = $equipment->image;

        $this->updateEquipment($equipment, ['image' => $this->photo('nova.jpg')])->assertRedirect('/equipment');

        $equipment->refresh();
        $this->assertNotSame($old, $equipment->image);
        Storage::disk(Equipment::imageDisk())->assertMissing($old);
        Storage::disk(Equipment::imageDisk())->assertExists($equipment->image);
    }

    public function test_the_image_can_be_removed(): void
    {
        $this->newEquipment(['image' => $this->photo()]);
        $equipment = Equipment::where('serial_number', 'UAC-AV-900')->first();
        $old = $equipment->image;

        $this->updateEquipment($equipment, ['remove_image' => '1']);

        $this->assertNull($equipment->fresh()->image);
        Storage::disk(Equipment::imageDisk())->assertMissing($old);
    }

    public function test_editing_without_a_file_keeps_the_image(): void
    {
        $this->newEquipment(['image' => $this->photo()]);
        $equipment = Equipment::where('serial_number', 'UAC-AV-900')->first();

        $this->updateEquipment($equipment, ['name' => 'Projetor renovado']);

        $this->assertSame($equipment->image, $equipment->fresh()->image);
        Storage::disk(Equipment::imageDisk())->assertExists($equipment->image);
    }

    public function test_deleting_the_equipment_deletes_its_image(): void
    {
        $this->newEquipment(['image' => $this->photo()]);
        $equipment = Equipment::where('serial_number', 'UAC-AV-900')->first();

        $this->actingAs($this->admin)->delete("/equipment/{$equipment->id}");

        Storage::disk(Equipment::imageDisk())->assertMissing($equipment->image);
    }

    public function test_files_that_are_not_images_are_refused(): void
    {
        $this->newEquipment(['image' => UploadedFile::fake()->create('manual.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors('image');

        $this->newEquipment(['image' => UploadedFile::fake()->create('logotipo.svg', 10, 'image/svg+xml')])
            ->assertSessionHasErrors('image');

        $this->assertSame(0, Equipment::count());
    }

    public function test_images_over_2_mb_are_refused(): void
    {
        $this->newEquipment(['image' => $this->photo('grande.jpg', 3000)])->assertSessionHasErrors('image');
    }

    public function test_the_image_is_shown_in_the_catalog_and_on_the_page(): void
    {
        $this->newEquipment(['image' => $this->photo()]);
        $equipment = Equipment::where('serial_number', 'UAC-AV-900')->first();

        $this->get('/equipment')->assertSee($equipment->imageUrl(), false);
        $this->get("/equipment/{$equipment->id}")->assertSee($equipment->imageUrl(), false);
    }

    public function test_the_api_accepts_an_image_and_returns_its_url(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->post('/api/equipment', [
            'name' => 'Câmara de vídeo 4K',
            'serial_number' => 'UAC-FV-900',
            'status' => 'available',
            'image' => $this->photo('camara.jpg'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated();
        $this->assertNotNull($response->json('data.image_url'));
        Storage::disk(Equipment::imageDisk())->assertExists(Equipment::first()->image);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Equipment $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create(['name' => 'Elektronik']);
        $this->item = Equipment::create([
            'code' => 'ELK-001',
            'name' => 'Laptop',
            'category_id' => $this->category->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_store_equipment_with_matching_data_and_uppercase_code(): void
    {
        $this->loginAsAdmin();

        $response = $this->post(route('equipment.store'), [
            'code' => 'elk-002',
            'name' => 'Monitor Operasional',
            'category_id' => $this->category->id,
            'is_active' => true,
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Peralatan berhasil ditambahkan.')
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'code' => 'ELK-002',
            'name' => 'Monitor Operasional',
            'category_id' => $this->category->id,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_all_fields_and_deactivate_equipment(): void
    {
        $this->loginAsAdmin();
        $newCategory = Category::create(['name' => 'Jaringan']);

        $response = $this->put(route('equipment.update', $this->item), [
            'code' => 'jar-009',
            'name' => 'Switch 24 Port',
            'category_id' => $newCategory->id,
            'is_active' => false,
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Perubahan berhasil disimpan.')
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'id' => $this->item->id,
            'code' => 'JAR-009',
            'name' => 'Switch 24 Port',
            'category_id' => $newCategory->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_equipment(): void
    {
        $this->loginAsAdmin();

        $response = $this->delete(route('equipment.destroy', $this->item));

        $response
            ->assertSessionHas('success', 'Peralatan berhasil dihapus.')
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseMissing('equipment', ['id' => $this->item->id]);
    }

    public function test_unknown_equipment_ids_return_not_found(): void
    {
        $this->loginAsAdmin();
        $missingId = 999999;

        $this->get("/equipment/{$missingId}/edit")->assertNotFound();
        $this->put("/equipment/{$missingId}", $this->payload())->assertNotFound();
        $this->delete("/equipment/{$missingId}")->assertNotFound();
    }

    public function test_create_form_uses_active_status_by_default(): void
    {
        $this->loginAsAdmin();

        $this->get(route('equipment.create'))
            ->assertOk()
            ->assertViewIs('equipment.form')
            ->assertViewHas('equipment', fn (Equipment $equipment): bool => ! $equipment->exists && $equipment->is_active === true
            );
    }

    private function loginAsAdmin(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    private function payload(): array
    {
        return $this->item->only('code', 'name', 'category_id', 'is_active');
    }
}

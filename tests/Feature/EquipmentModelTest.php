<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_equipment_belongs_to_category(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $equipment = $this->createEquipment($category);

        $this->assertTrue($equipment->category->is($category));
    }

    public function test_equipment_casts_active_status_and_category_id(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $equipment = $this->createEquipment($category, [
            'category_id' => (string) $category->id,
            'is_active' => '0',
        ])->fresh();

        $this->assertIsBool($equipment->is_active);
        $this->assertFalse($equipment->is_active);
        $this->assertIsInt($equipment->category_id);
        $this->assertSame($category->id, $equipment->category_id);
    }

    public function test_equipment_code_is_unique_at_database_level(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $this->createEquipment($category, ['code' => 'ELK-001']);

        $this->expectException(QueryException::class);

        $this->createEquipment($category, ['code' => 'ELK-001', 'name' => 'Monitor']);
    }

    public function test_category_cannot_be_deleted_while_used_by_equipment(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $equipment = $this->createEquipment($category);

        try {
            $category->delete();
            $this->fail('Kategori yang masih digunakan seharusnya tidak dapat dihapus.');
        } catch (QueryException) {
            $this->assertDatabaseHas('categories', ['id' => $category->id]);
            $this->assertDatabaseHas('equipment', ['id' => $equipment->id]);
        }
    }

    public function test_category_name_is_unique_at_database_level(): void
    {
        Category::create(['name' => 'Elektronik']);

        $this->expectException(QueryException::class);

        Category::create(['name' => 'Elektronik']);
    }

    private function createEquipment(Category $category, array $override = []): Equipment
    {
        return Equipment::create([
            'code' => 'ELK-001',
            'name' => 'Laptop',
            'category_id' => $category->id,
            'is_active' => true,
            ...$override,
        ]);
    }
}

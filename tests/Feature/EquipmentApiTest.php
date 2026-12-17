<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentApiTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create(['name' => 'Elektronik']);
    }

    public function test_authenticated_user_receives_expected_equipment_json_contract(): void
    {
        $this->loginAsViewer();
        $equipment = $this->createEquipment('ELK-001', 'Laptop', false);

        $response = $this->getJson(route('api.equipment'));

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'code',
                    'name',
                    'category',
                    'is_active',
                ]],
            ])
            ->assertJsonPath('data.0.id', $equipment->id)
            ->assertJsonPath('data.0.code', 'ELK-001')
            ->assertJsonPath('data.0.name', 'Laptop')
            ->assertJsonPath('data.0.category', 'Elektronik')
            ->assertJsonPath('data.0.is_active', false);

        $this->assertIsBool($response->json('data.0.is_active'));
    }

    public function test_api_orders_equipment_by_code(): void
    {
        $this->loginAsViewer();
        $this->createEquipment('Z-003', 'Printer');
        $this->createEquipment('A-001', 'Laptop');
        $this->createEquipment('M-002', 'Monitor');

        $response = $this->getJson(route('api.equipment'))->assertOk();

        $this->assertSame(
            ['A-001', 'M-002', 'Z-003'],
            collect($response->json('data'))->pluck('code')->all(),
        );
    }

    public function test_api_returns_empty_data_array_when_no_equipment_exists(): void
    {
        $this->loginAsViewer();

        $this->getJson(route('api.equipment'))
            ->assertOk()
            ->assertExactJson(['data' => []]);
    }

    private function loginAsViewer(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));
    }

    private function createEquipment(string $code, string $name, bool $active = true): Equipment
    {
        return Equipment::create([
            'code' => $code,
            'name' => $name,
            'category_id' => $this->category->id,
            'is_active' => $active,
        ]);
    }
}

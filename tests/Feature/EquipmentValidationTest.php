<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EquipmentValidationTest extends TestCase
{
    use RefreshDatabase;

    private const MISSING = '__MISSING_FIELD__';

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->category = Category::create(['name' => 'Elektronik']);
    }

    #[DataProvider('invalidPayloadProvider')]
    public function test_store_rejects_invalid_payload_without_saving_data(
        string $field,
        mixed $invalidValue,
    ): void {
        $payload = $this->validPayload();

        if ($invalidValue === self::MISSING) {
            unset($payload[$field]);
        } else {
            $payload[$field] = $invalidValue;
        }

        $this->post(route('equipment.store'), $payload)
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('equipment', 0);
    }

    public static function invalidPayloadProvider(): array
    {
        return [
            'code wajib diisi' => ['code', self::MISSING],
            'code maksimal 30 karakter' => ['code', str_repeat('A', 31)],
            'name wajib diisi' => ['name', self::MISSING],
            'name maksimal 150 karakter' => ['name', str_repeat('N', 151)],
            'category_id wajib diisi' => ['category_id', self::MISSING],
            'kategori harus terdaftar' => ['category_id', 999999],
            'is_active wajib diisi' => ['is_active', self::MISSING],
            'is_active harus boolean' => ['is_active', 'bukan-boolean'],
        ];
    }

    public function test_duplicate_code_is_rejected_without_creating_another_record(): void
    {
        Equipment::create($this->validPayload(['code' => 'ELK-001']));

        $this->post(route('equipment.store'), $this->validPayload(['code' => 'elk-001']))
            ->assertSessionHasErrors('code');

        $this->assertDatabaseCount('equipment', 1);
    }

    public function test_update_can_keep_its_own_code(): void
    {
        $equipment = Equipment::create($this->validPayload(['code' => 'ELK-001']));

        $this->put(
            route('equipment.update', $equipment),
            $this->validPayload(['code' => 'ELK-001', 'name' => 'Laptop Baru']),
        )
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'code' => 'ELK-001',
            'name' => 'Laptop Baru',
        ]);
    }

    public function test_update_cannot_use_another_equipments_code(): void
    {
        $first = Equipment::create($this->validPayload(['code' => 'ELK-001']));
        $second = Equipment::create($this->validPayload([
            'code' => 'ELK-002',
            'name' => 'Monitor',
        ]));

        $this->put(
            route('equipment.update', $second),
            $this->validPayload(['code' => $first->code, 'name' => 'Tidak boleh tersimpan']),
        )->assertSessionHasErrors('code');

        $this->assertDatabaseHas('equipment', [
            'id' => $second->id,
            'code' => 'ELK-002',
            'name' => 'Monitor',
        ]);
    }

    private function validPayload(array $override = []): array
    {
        return [
            'code' => 'ELK-009',
            'name' => 'Laptop Operasional',
            'category_id' => $this->category->id,
            'is_active' => true,
            ...$override,
        ];
    }
}

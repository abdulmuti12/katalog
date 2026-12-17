<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper untuk membuat user dengan role tertentu.
     */
    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => $role,
        ])->save();

        return $user;
    }

    /**
     * Helper untuk membuat equipment.
     */
    private function createEquipment(): Equipment
    {
        $category = Category::create([
            'name' => 'Elektronik',
        ]);

        return Equipment::create([
            'code' => 'EQ-001',
            'name' => 'Laptop',
            'category_id' => $category->id,
            'is_active' => true,
        ]);
    }

    /**
     * Admin dapat membuka form tambah equipment.
     */
    public function test_admin_can_open_create_equipment_form(): void
    {
        $admin = $this->createUserWithRole('admin');

        $response = $this->actingAs($admin)
            ->get(route('equipment.create'));

        $response->assertOk();
    }

    /**
     * Admin dapat membuka form edit equipment.
     */
    public function test_admin_can_open_edit_equipment_form(): void
    {
        $admin = $this->createUserWithRole('admin');
        $equipment = $this->createEquipment();

        $response = $this->actingAs($admin)
            ->get(route('equipment.edit', $equipment));

        $response->assertOk();
    }

    /**
     * Viewer tidak dapat membuka form tambah.
     */
    public function test_viewer_cannot_open_create_equipment_form(): void
    {
        $viewer = $this->createUserWithRole('viewer');

        $response = $this->actingAs($viewer)
            ->get(route('equipment.create'));

        $response->assertForbidden();
    }

    /**
     * Viewer tidak dapat membuka form edit.
     */
    public function test_viewer_cannot_open_edit_equipment_form(): void
    {
        $viewer = $this->createUserWithRole('viewer');
        $equipment = $this->createEquipment();

        $response = $this->actingAs($viewer)
            ->get(route('equipment.edit', $equipment));

        $response->assertForbidden();
    }

    /**
     * Viewer tidak dapat menyimpan equipment.
     */
    public function test_viewer_cannot_store_equipment(): void
    {
        $viewer = $this->createUserWithRole('viewer');

        $response = $this->actingAs($viewer)
            ->post(route('equipment.store'), [
                'code' => 'EQ-002',
                'name' => 'Monitor',
                'category_id' => 1,
                'is_active' => true,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('equipment', [
            'code' => 'EQ-002',
        ]);
    }

    /**
     * Viewer tidak dapat mengupdate equipment.
     */
    public function test_viewer_cannot_update_equipment(): void
    {
        $viewer = $this->createUserWithRole('viewer');
        $equipment = $this->createEquipment();

        $response = $this->actingAs($viewer)
            ->put(route('equipment.update', $equipment), [
                'code' => 'EQ-UPDATED',
                'name' => 'Updated Laptop',
                'category_id' => $equipment->category_id,
                'is_active' => true,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'code' => 'EQ-001',
            'name' => 'Laptop',
        ]);
    }

    /**
     * Viewer tidak dapat menghapus equipment.
     */
    public function test_viewer_cannot_delete_equipment(): void
    {
        $viewer = $this->createUserWithRole('viewer');
        $equipment = $this->createEquipment();

        $response = $this->actingAs($viewer)
            ->delete(route('equipment.destroy', $equipment));

        $response->assertForbidden();

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
        ]);
    }

    /**
     * Viewer tetap dapat melihat daftar equipment.
     */
    public function test_viewer_can_view_equipment_list(): void
    {
        $viewer = $this->createUserWithRole('viewer');

        $response = $this->actingAs($viewer)
            ->get(route('equipment.index'));

        $response->assertOk();
    }

    /**
     * Viewer tetap dapat mengakses API equipment.
     */
    public function test_viewer_can_access_equipment_api(): void
    {
        $viewer = $this->createUserWithRole('viewer');

        $response = $this->actingAs($viewer)
            ->getJson(route('api.equipment'));

        $response->assertOk();
        $response->assertJsonStructure([
            'data',
        ]);
    }

    /**
     * Guest tidak dapat mengakses API equipment.
     */
    public function test_guest_cannot_access_equipment_api(): void
    {
        $response = $this->getJson(route('api.equipment'));

        $response->assertUnauthorized();
    }

    /**
     * Role selain admin tidak dapat mengelola equipment.
     */
    public function test_other_roles_cannot_manage_equipment(): void
    {
        $roles = ['manager', 'editor', 'staff'];

        $equipment = $this->createEquipment();

        foreach ($roles as $role) {
            $user = $this->createUserWithRole($role);

            $response = $this->actingAs($user)
                ->get(route('equipment.create'));

            $response->assertForbidden();
        }
    }
}

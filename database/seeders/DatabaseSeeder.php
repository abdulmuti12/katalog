<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([User::ROLE_ADMIN => 'Admin', User::ROLE_VIEWER => 'Viewer'] as $role => $name) {
            User::unguarded(fn () => User::updateOrCreate(
                ['email' => "$role@example.com"],
                ['name' => $name, 'password' => 'password', 'role' => $role],
            ));
        }

        $categories = collect(['Elektronik', 'Furnitur', 'Alat Tulis', 'Jaringan'])
            ->mapWithKeys(fn ($name) => [$name => Category::firstOrCreate(['name' => $name])->id]);

        $items = [
            ['ELK-001', 'Laptop Lenovo ThinkPad', 'Elektronik', true],
            ['FUR-001', 'Kursi Kerja Ergonomis', 'Furnitur', true],
            ['JAR-001', 'Switch 24 Port', 'Jaringan', false],
        ];

        foreach ($items as [$code, $name, $category, $active]) {
            Equipment::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'category_id' => $categories[$category], 'is_active' => $active],
            );
        }
    }
}

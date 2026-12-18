<?php

namespace Database\Seeders;

use App\Models\Catalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * @var list<array{name: string, description: string, sort_order: int}>
     */
    private array $catalogs = [
        ['name' => 'Aqua Glass', 'description' => 'Panel kaca bening, bubble, dan cahaya biru.', 'sort_order' => 1],
        ['name' => 'Sky', 'description' => 'Langit cerah dengan awan dan gradient lembut.', 'sort_order' => 2],
        ['name' => 'Dandelion', 'description' => 'Rumput hijau, dandelion, dan angin sepoi.', 'sort_order' => 3],
        ['name' => 'Coral', 'description' => 'Biru laut, ikan, dan gelembung air.', 'sort_order' => 4],
        ['name' => 'Chrome', 'description' => 'Kilau logam, bevel, dan tombol glossy.', 'sort_order' => 5],
    ];

    public function run(): void
    {
        foreach ($this->catalogs as $catalog) {
            Catalog::query()->updateOrCreate(
                ['slug' => Str::slug($catalog['name'])],
                [
                    'name' => $catalog['name'],
                    'description' => $catalog['description'],
                    'sort_order' => $catalog['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}

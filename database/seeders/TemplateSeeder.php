<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Template;
use App\Support\TemplateConfig;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TemplateSeeder extends Seeder
{
    /**
     * @var list<array{catalog: string, name: string, description: string, palette: array<string, string>, font: string, glass: float}>
     */
    private array $templates = [
        [
            'catalog' => 'aqua-glass',
            'name' => 'Aqua Bening',
            'description' => 'Panel kaca dengan gelembung dan gradient biru muda.',
            'palette' => ['sky' => '#8fd0ff', 'surface' => '#ffffff', 'accent' => '#2b8fd9', 'ink' => '#0f2f4f'],
            'font' => 'helvetica',
            'glass' => 0.7,
        ],
        [
            'catalog' => 'sky',
            'name' => 'Langit Pagi',
            'description' => 'Langit biru cerah dengan awan putih dan hijau rumput.',
            'palette' => ['sky' => '#6fc3ff', 'surface' => '#f6fbff', 'accent' => '#3fa34d', 'ink' => '#123456'],
            'font' => 'segoe',
            'glass' => 0.5,
        ],
        [
            'catalog' => 'coral',
            'name' => 'Karang Biru',
            'description' => 'Nuansa laut dalam dengan aksen jingga karang.',
            'palette' => ['sky' => '#5bb8e8', 'surface' => '#ffffff', 'accent' => '#ff7a4d', 'ink' => '#0b3b57'],
            'font' => 'grotesk',
            'glass' => 0.6,
        ],
    ];

    public function run(): void
    {
        foreach ($this->templates as $template) {
            $catalog = Catalog::query()->where('slug', $template['catalog'])->first();

            if ($catalog === null) {
                continue;
            }

            $config = TemplateConfig::defaults();
            $config['palette'] = $template['palette'];
            $config['font'] = $template['font'];
            $config['glass'] = $template['glass'];

            Template::query()->updateOrCreate(
                ['slug' => Str::slug($template['name'])],
                [
                    'catalog_id' => $catalog->id,
                    'name' => $template['name'],
                    'description' => $template['description'],
                    'config' => $config,
                    'is_active' => true,
                ],
            );
        }
    }
}

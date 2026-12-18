<?php

namespace App\Support;

use Illuminate\Validation\Rule;

final class TemplateConfig
{
    /**
     * @var list<string>
     */
    public const SECTION_KEYS = [
        'couple',
        'countdown',
        'events',
        'story',
        'gallery',
        'wallets',
        'music',
        'rsvp',
        'wishes',
    ];

    /**
     * @var list<string>
     */
    public const FONTS = [
        'helvetica',
        'segoe',
        'grotesk',
        'pixel',
        'serif',
    ];

    /**
     * @var array<string, string>
     */
    public const DEFAULT_PALETTE = [
        'sky' => '#8fd0ff',
        'surface' => '#ffffff',
        'accent' => '#2f9e44',
        'ink' => '#16324f',
    ];

    /**
     * @return array<string, string>
     */
    public static function sectionLabels(): array
    {
        return [
            'couple' => 'Mempelai',
            'countdown' => 'Hitung mundur',
            'events' => 'Acara',
            'story' => 'Cerita Cinta',
            'gallery' => 'Galeri',
            'wallets' => 'Dompet Digital',
            'music' => 'Musik',
            'rsvp' => 'RSVP',
            'wishes' => 'Ucapan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function fontLabels(): array
    {
        return [
            'helvetica' => 'Helvetica',
            'segoe' => 'Segoe UI',
            'grotesk' => 'Grotesk',
            'pixel' => 'Pixel',
            'serif' => 'Serif',
        ];
    }

    /**
     * @return array{palette: array<string, string>, font: string, glass: float, sections: list<array{key: string, visible: bool}>}
     */
    public static function defaults(): array
    {
        return [
            'palette' => self::DEFAULT_PALETTE,
            'font' => 'helvetica',
            'glass' => 0.6,
            'sections' => array_map(
                fn (string $key): array => ['key' => $key, 'visible' => true],
                self::SECTION_KEYS,
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function rules(): array
    {
        return [
            'palette' => ['required', 'array'],
            'palette.sky' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'palette.surface' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'palette.accent' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'palette.ink' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'font' => ['required', 'string', Rule::in(self::FONTS)],
            'glass' => ['required', 'numeric', 'between:0,1'],
            'sections' => ['required', 'array', 'min:1'],
            'sections.*.key' => ['required', 'string', 'distinct', Rule::in(self::SECTION_KEYS)],
            'sections.*.visible' => ['required', 'boolean'],
        ];
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array{palette: array<string, string>, font: string, glass: float, sections: list<array{key: string, visible: bool}>}
     */
    public static function normalize(array $config): array
    {
        $defaults = self::defaults();

        $sections = $config['sections'] ?? $defaults['sections'];

        return [
            'palette' => array_merge($defaults['palette'], $config['palette'] ?? []),
            'font' => $config['font'] ?? $defaults['font'],
            'glass' => (float) ($config['glass'] ?? $defaults['glass']),
            'sections' => array_values(array_map(
                fn (array $section): array => [
                    'key' => (string) $section['key'],
                    'visible' => (bool) $section['visible'],
                ],
                $sections,
            )),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Theme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Theme>
 */
class ThemeFactory extends Factory
{
    // Thèmes fixes — pas besoin de Faker ici
    private static array $themes = [
        ['name' => 'Horreur',      'color' => '#dc3545'],
        ['name' => 'Cyber',        'color' => '#0dcaf0'],
        ['name' => 'Mystère',      'color' => '#6f42c1'],
        ['name' => 'Historique',   'color' => '#fd7e14'],
        ['name' => 'Espionnage',   'color' => '#198754'],
        ['name' => 'Science-Fiction', 'color' => '#0d6efd'],
    ];

    private static int $index = 0;

    public function definition(): array
    {
        $theme = self::$themes[self::$index % count(self::$themes)];
        self::$index++;

        return [
            'name'  => $theme['name'],
            'color' => $theme['color'],
        ];
    }
}

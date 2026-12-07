<?php

namespace Database\Factories;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlbumFactory extends Factory
{
    public function definition(): array
    {
        return [
            'artist_id' => Artist::factory(),
            'titulo' => fake()->words(3, true),
            'ano_lancamento' => fake()->numberBetween(1995, 2026),
            'capa_path' => 'https://picsum.photos/seed/album' . fake()->unique()->numberBetween(1, 9999) . '/500/500',
        ];
    }
}

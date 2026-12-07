<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArtistFactory extends Factory
{
    public function definition(): array
    {
        $generos = ['Pop', 'Rock', 'MPB', 'Trap', 'Eletrônica', 'Indie', 'R&B', 'Sertanejo'];
        return [
            'nome' => fake()->name(),
            'genero' => fake()->randomElement($generos),
            'biografia' => fake()->paragraph(2),
            'foto_url' => 'https://picsum.photos/seed/' . fake()->unique()->word() . '/400/400',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlaylistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nome' => 'Mix ' . ucfirst(fake()->words(2, true)),
            'descricao' => fake()->sentence(),
            'capa_path' => 'https://picsum.photos/seed/pl' . fake()->unique()->numberBetween(1, 9999) . '/500/500',
            'publica' => true,
        ];
    }
}

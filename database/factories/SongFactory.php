<?php

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;

class SongFactory extends Factory
{
    public function definition(): array
    {
       
        $sampleAudios = [
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-10.mp3',
        ];

        return [
            'album_id' => Album::factory(),
            'nome' => ucfirst(fake()->words(fake()->numberBetween(2, 4), true)),
            'duracao_segundos' => fake()->numberBetween(130, 310),
            'numero_faixa' => fake()->numberBetween(1, 12),
            'arquivo_mp3' => fake()->randomElement($sampleAudios),
        ];
    }
}

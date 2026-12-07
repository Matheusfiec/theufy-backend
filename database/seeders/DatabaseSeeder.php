<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
      
        $aluno = User::factory()->create([
            'name' => 'Aluno FIEC',
            'email' => 'aluno@fiecfy.com',
            'password' => Hash::make('123456'),
        ]);

        
        $buscas = ['matue', 'coldplay', 'alok'];
        $musicasImportadas = collect();

        foreach ($buscas as $termo) {
            $response = Http::withoutVerifying()->get('https://api.deezer.com/search', [
                'q' => $termo,
                'limit' => 4,
            ]);

            if ($response->successful()) {
                foreach ($response->json('data', []) as $item) {
                    if (empty($item['preview'])) {
                        continue;
                    }

                    $artista = Artist::firstOrCreate(
                        ['nome' => $item['artist']['name']],
                        ['foto_url' => $item['artist']['picture_medium'] ?? null]
                    );

                    $album = Album::firstOrCreate(
                        [
                            'titulo' => mb_strtoupper(trim($item['album']['title']), 'UTF-8'),
                            'artist_id' => $artista->id,
                        ],
                        [
                            'capa_path' => $item['album']['cover_medium'] ?? null,
                            'ano_lancamento' => date('Y'),
                        ]
                    );

                    $song = Song::firstOrCreate(
                        [
                            'nome' => $item['title'],
                            'album_id' => $album->id,
                        ],
                        [
                            'duracao_segundos' => $item['duration'],
                            'numero_faixa' => 1,
                            'arquivo_mp3' => $item['preview'],
                        ]
                    );

                    $musicasImportadas->push($song);
                }
            }
        }

       
        if ($musicasImportadas->isNotEmpty()) {
            $playlist = Playlist::create([
                'user_id' => $aluno->id,
                'nome' => 'Destaques THEUfy',
                'descricao' => 'Faixas Musicais',
                'publica' => true,
            ]);

            $playlist->songs()->attach($musicasImportadas->take(6)->pluck('id'));
        }
    }
}
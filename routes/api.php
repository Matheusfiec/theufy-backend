<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\PlaylistController;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

// Rotas Públicas de Autenticação
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rotas Públicas de Leitura (Catálogo)
Route::get('/artistas', [ArtistaController::class, 'index']);
Route::get('/artistas/{artist}', [ArtistaController::class, 'show']);

Route::get('/albuns', [AlbumController::class, 'index']);
Route::get('/albuns/{album}', [AlbumController::class, 'show']);

Route::get('/musicas', [MusicaController::class, 'index']);
Route::get('/musicas/{song}', [MusicaController::class, 'show']);

Route::get('/playlists', [PlaylistController::class, 'index']);
Route::get('/playlists/{playlist}', [PlaylistController::class, 'show']);

// Busca Pública na API da Deezer 
Route::get('/deezer/buscar', function (Request $request) {
    $termo = $request->query('q', 'top brasil');

    $response = Http::withoutVerifying()->get('https://api.deezer.com/search', [
        'q' => $termo,
        'limit' => 15,
    ]);

    if ($response->failed()) {
        return response()->json(['mensagem' => 'Erro ao consultar a Deezer'], 502);
    }

    $musicas = collect($response->json('data'))
        ->filter(fn ($item) => !empty($item['preview']))
        ->map(function ($item) {
            return [
                'deezer_id' => $item['id'],
                'nome'      => $item['title'],
                'duracao'   => $item['duration'],
                'audio_url' => $item['preview'],
                'artista'   => [
                    'nome'     => $item['artist']['name'],
                    'foto_url' => $item['artist']['picture_medium'],
                ],
                'album'     => [
                    'nome'     => $item['album']['title'],
                    'capa_url' => $item['album']['cover_medium'],
                ],
            ];
        })
        ->values();

    return response()->json(['data' => $musicas]);
});


Route::get('/deezer/stream', function (Request $request) {
    $termo = $request->query('q');
    if (!$termo) {
        return response()->json(['url' => null], 400);
    }

    $response = Http::withoutVerifying()->get('https://api.deezer.com/search', [
        'q' => $termo,
        'limit' => 1,
    ]);

    return response()->json([
        'url' => $response->json('data.0.preview'),
    ]);
});

// Rotas Protegidas pelo Middleware auth:sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Atualizar foto e nome do Perfil do Usuário
    Route::post('/perfil/foto', function (Request $request) {
        $request->validate([
            'name'     => ['nullable', 'string', 'max:255'],
            'avatar'   => ['nullable', 'image', 'max:4096'],
            'foto_url' => ['nullable', 'url'],
        ]);

        $user = $request->user();

        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        $novaUrl = null;

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $novaUrl = asset('storage/' . $path);
        } elseif ($request->filled('foto_url')) {
            $novaUrl = $request->foto_url;
        }

        if ($novaUrl) {
           
            if (Schema::hasColumn('users', 'avatar_url')) {
                $user->avatar_url = $novaUrl;
            } elseif (Schema::hasColumn('users', 'foto_path')) {
                $user->foto_path = $novaUrl;
            } elseif (Schema::hasColumn('users', 'avatar')) {
                $user->avatar = $novaUrl;
            }
        }

        $user->save();

       
        $userData = $user->toArray();
        $userData['avatar_url'] = $novaUrl
            ?? $user->avatar_url
            ?? $user->foto_path
            ?? $user->avatar
            ?? null;

        return response()->json([
            'mensagem' => 'Perfil atualizado com sucesso!',
            'user'     => $userData,
        ]);
    });

  
    Route::post('/deezer/importar', function (Request $request) {
        $dados = $request->validate([
            'nome'             => ['required', 'string'],
            'duracao'          => ['required', 'integer'],
            'audio_url'        => ['required', 'url'],
            'artista.nome'     => ['required', 'string'],
            'artista.foto_url' => ['nullable', 'url'],
            'album.nome'       => ['required', 'string'],
            'album.capa_url'   => ['nullable', 'url'],
        ]);

        // 1. Cria ou busca o Artista
        $artista = Artist::firstOrCreate(
            ['nome' => $dados['artista']['nome']],
            ['foto_url' => $dados['artista']['foto_url'] ?? null]
        );

        // 2. Cria ou busca o Álbum
        $album = Album::firstOrCreate(
            [
                'titulo'    => mb_strtoupper(trim($dados['album']['nome']), 'UTF-8'),
                'artist_id' => $artista->id,
            ],
            [
                'capa_path'      => $dados['album']['capa_url'] ?? null,
                'ano_lancamento' => date('Y'),
            ]
        );

        // 3. Cria ou busca a Música
        $musica = Song::firstOrCreate(
            [
                'nome'     => $dados['nome'],
                'album_id' => $album->id,
            ],
            [
                'duracao_segundos' => $dados['duracao'],
                'numero_faixa'     => 1,
                'arquivo_mp3'      => $dados['audio_url'],
            ]
        );

        return response()->json([
            'mensagem' => "Música \"{$musica->nome}\" importada com sucesso!",
            'data'     => $musica->load('album.artist'),
        ], 201);
    });

   
    Route::post('/artistas', [ArtistaController::class, 'store']);
    Route::put('/artistas/{artist}', [ArtistaController::class, 'update']);
    Route::delete('/artistas/{artist}', [ArtistaController::class, 'destroy']);

    Route::post('/albuns', [AlbumController::class, 'store']);
    Route::put('/albuns/{album}', [AlbumController::class, 'update']);
    Route::delete('/albuns/{album}', [AlbumController::class, 'destroy']);

    Route::post('/musicas', [MusicaController::class, 'store']);
    Route::put('/musicas/{song}', [MusicaController::class, 'update']);
    Route::delete('/musicas/{song}', [MusicaController::class, 'destroy']);

  
    Route::post('/playlists', [PlaylistController::class, 'store']);
    Route::put('/playlists/{playlist}', [PlaylistController::class, 'update']);
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy']);
    Route::post('/playlists/{playlist}/musicas', [PlaylistController::class, 'addSong']);
    Route::delete('/playlists/{playlist}/musicas/{songId}', [PlaylistController::class, 'removeSong']);
});
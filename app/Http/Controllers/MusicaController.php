<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class MusicaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Song::with('album.artist');

        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        return SongResource::collection($query->paginate(15));
    }

    public function store(StoreSongRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('audio')) {
            $data['arquivo_mp3'] = $request->file('audio')->store('musicas', 'public');
        }

        $song = Song::create($data);
        $song->load('album.artist');

        return response()->json([
            'mensagem' => 'Música cadastrada com sucesso',
            'data' => new SongResource($song),
        ], 201);
    }

    public function show(Song $song): SongResource
    {
        $song->load('album.artist');
        return new SongResource($song);
    }

    public function update(UpdateSongRequest $request, Song $song): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('audio')) {
            if ($song->arquivo_mp3 && !str_starts_with($song->arquivo_mp3, 'http')) {
                Storage::disk('public')->delete($song->arquivo_mp3);
            }
            $data['arquivo_mp3'] = $request->file('audio')->store('musicas', 'public');
        }

        $song->update($data);
        $song->load('album.artist');

        return response()->json([
            'mensagem' => 'Música atualizada com sucesso!',
            'data' => new SongResource($song),
        ]);
    }

    public function destroy(Song $song): JsonResponse
    {
        $song->delete();

        return response()->json([
            'mensagem' => 'Música removida com sucesso!',
        ]);
    }
}

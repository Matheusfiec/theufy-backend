<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlaylistRequest;
use App\Http\Requests\UpdatePlaylistRequest;
use App\Http\Resources\PlaylistResource;
use App\Models\Playlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class PlaylistController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Playlist::with(['user', 'songs.album.artist']);

        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        return PlaylistResource::collection($query->paginate(15));
    }

    public function store(StorePlaylistRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('capa')) {
            $data['capa_path'] = $request->file('capa')->store('playlists', 'public');
        } elseif ($request->filled('capa_url')) {
            $data['capa_path'] = $request->capa_url;
        }

        $playlist = Playlist::create($data);
        $playlist->load(['user', 'songs.album.artist']);

        return response()->json([
            'mensagem' => 'Playlist criada com sucesso!',
            'data' => new PlaylistResource($playlist),
        ], 201);
    }

    public function show(Playlist $playlist): PlaylistResource
    {
        $playlist->load(['user', 'songs.album.artist']);
        return new PlaylistResource($playlist);
    }

    public function update(Request $request, Playlist $playlist): JsonResponse
    {
        if ((int) $playlist->user_id !== (int) $request->user()->id) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Sem permissão para editar esta playlist.'], 403);
        }

        $data = $request->validate([
            'nome'      => ['sometimes', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'capa'      => ['nullable', 'image', 'max:4096'],
            'capa_url'  => ['nullable', 'string'],
        ]);

        if ($request->hasFile('capa')) {
            if ($playlist->capa_path && !str_starts_with($playlist->capa_path, 'http')) {
                Storage::disk('public')->delete($playlist->capa_path);
            }
            $data['capa_path'] = $request->file('capa')->store('playlists', 'public');
        } elseif ($request->filled('capa_url')) {
            $data['capa_path'] = $request->capa_url;
        }

        $playlist->update($data);
        $playlist->load(['user', 'songs.album.artist']);

        return response()->json([
            'mensagem' => 'Playlist atualizada com sucesso',
            'data' => new PlaylistResource($playlist),
        ]);
    }

    public function destroy(Request $request, Playlist $playlist): JsonResponse
    {
        if ((int) $playlist->user_id !== (int) $request->user()->id) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Sem permissão para excluir esta playlist.'], 403);
        }

        $playlist->delete();

        return response()->json([
            'mensagem' => 'Playlist movida para a lixeira com sucesso!',
        ]);
    }

    public function addSong(Request $request, Playlist $playlist): JsonResponse
    {
        if ((int) $playlist->user_id !== (int) $request->user()->id) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Sem permissão para alterar esta playlist.'], 403);
        }

        $request->validate([
            'song_id' => ['required', 'integer', 'exists:songs,id'],
        ]);

        $playlist->songs()->syncWithoutDetaching([$request->song_id]);
        $playlist->load(['user', 'songs.album.artist']);

        return response()->json([
            'mensagem' => 'Música adicionada à playlist!',
            'data' => new PlaylistResource($playlist),
        ]);
    }

    public function removeSong(Request $request, Playlist $playlist, int $songId): JsonResponse
    {
        if ((int) $playlist->user_id !== (int) $request->user()->id) {
            return response()->json(['status' => 'erro', 'mensagem' => 'Sem permissão para alterar esta playlist.'], 403);
        }

        $playlist->songs()->detach($songId);
        $playlist->load(['user', 'songs.album.artist']);

        return response()->json([
            'mensagem' => 'Música removida da playlist!',
            'data' => new PlaylistResource($playlist),
        ]);
    }
}
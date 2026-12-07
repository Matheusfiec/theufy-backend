<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Album::with(['artist', 'songs']);

        if ($request->filled('nome')) {
            $query->where('titulo', 'like', '%' . $request->nome . '%');
        }

        return AlbumResource::collection($query->paginate(15));
    }

    public function store(StoreAlbumRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('capa')) {
            $data['capa_path'] = $request->file('capa')->store('capas', 'public');
        }

        $album = Album::create($data);
        $album->load(['artist', 'songs']);

        return response()->json([
            'mensagem' => 'Álbum cadastrado com sucesso!',
            'data' => new AlbumResource($album),
        ], 201);
    }

    public function show(Album $album): AlbumResource
    {
        $album->load(['artist', 'songs']);
        return new AlbumResource($album);
    }

    public function update(UpdateAlbumRequest $request, Album $album): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('capa')) {
            if ($album->capa_path && !str_starts_with($album->capa_path, 'http')) {
                Storage::disk('public')->delete($album->capa_path);
            }
            $data['capa_path'] = $request->file('capa')->store('capas', 'public');
        }

        $album->update($data);
        $album->load(['artist', 'songs']);

        return response()->json([
            'mensagem' => 'Álbum atualizado com sucesso!',
            'data' => new AlbumResource($album),
        ]);
    }

    public function destroy(Album $album): JsonResponse
    {
        // SoftDeletes
        $album->delete();

        return response()->json([
            'mensagem' => 'Álbum movido para a lixeira com sucesso!',
        ]);
    }
}

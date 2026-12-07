<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArtistRequest;
use App\Http\Requests\UpdateArtistRequest;
use App\Http\Resources\ArtistResource;
use App\Models\Artist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArtistaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Artist::with('albums');

        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        return ArtistResource::collection($query->paginate(15));
    }

    public function store(StoreArtistRequest $request): JsonResponse
    {
        $artist = Artist::create($request->validated());

        return response()->json([
            'mensagem' => 'Artista cadastrado com sucesso!',
            'data' => new ArtistResource($artist),
        ], 201);
    }

    public function show(Artist $artist): ArtistResource
    {
        $artist->load('albums.songs');
        return new ArtistResource($artist);
    }

    public function update(UpdateArtistRequest $request, Artist $artist): JsonResponse
    {
        $artist->update($request->validated());

        return response()->json([
            'mensagem' => 'Artista atualizado com sucesso!',
            'data' => new ArtistResource($artist),
        ]);
    }

    public function destroy(Artist $artist): JsonResponse
    {
        $artist->delete();

        return response()->json([
            'mensagem' => 'Artista removido com sucesso!',
        ]);
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AlbumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $capaUrl = null;
        if ($this->capa_path) {
            $capaUrl = str_starts_with($this->capa_path, 'http')
                ? $this->capa_path
                : asset(Storage::url($this->capa_path));
        }

        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'ano_lancamento' => $this->ano_lancamento,
            'capa_url' => $capaUrl,
            'criado_em' => $this->created_at?->toISOString(),
            'artista' => new ArtistResource($this->whenLoaded('artist')),
            'musicas' => SongResource::collection($this->whenLoaded('songs')),
        ];
    }
}

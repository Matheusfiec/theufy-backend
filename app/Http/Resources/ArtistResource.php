<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'genero' => $this->genero,
            'biografia' => $this->biografia,
            'foto_url' => $this->foto_url,
            'albuns' => AlbumResource::collection($this->whenLoaded('albums')),
        ];
    }
}

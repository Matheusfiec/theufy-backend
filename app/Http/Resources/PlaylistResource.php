<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PlaylistResource extends JsonResource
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
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'publica' => $this->publica,
            'capa_url' => $capaUrl,
            'criado_em' => $this->created_at?->toISOString(),
            'criador' => new UserResource($this->whenLoaded('user')),
            'musicas' => SongResource::collection($this->whenLoaded('songs')),
            'total_musicas' => $this->whenLoaded('songs', fn () => $this->songs->count()),
        ];
    }
}

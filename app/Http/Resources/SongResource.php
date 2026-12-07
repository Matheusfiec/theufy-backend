<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SongResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $audioUrl = null;
        if ($this->arquivo_mp3) {
            $audioUrl = str_starts_with($this->arquivo_mp3, 'http')
                ? $this->arquivo_mp3
                : asset(Storage::url($this->arquivo_mp3));
        }

        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'numero_faixa' => $this->numero_faixa,
            'duracao_segundos' => $this->duracao_segundos,
            'duracao_formatada' => $this->duracao_formatada,
            'audio_url' => $audioUrl,
            'criado_em' => $this->created_at?->toISOString(),
            'album' => new AlbumResource($this->whenLoaded('album')),
        ];
    }
}

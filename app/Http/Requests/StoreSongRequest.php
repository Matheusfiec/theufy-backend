<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'album_id' => ['required', 'integer', 'exists:albums,id'],
            'nome' => ['required', 'string', 'min:1', 'max:150'],
            'duracao_segundos' => ['required', 'integer', 'min:1', 'max:7200'],
            'numero_faixa' => ['nullable', 'integer', 'min:1', 'max:200'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:20480'],
            'arquivo_mp3' => ['nullable', 'string', 'max:500'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArtistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:2', 'max:150'],
            'genero' => ['nullable', 'string', 'max:80'],
            'biografia' => ['nullable', 'string'],
            'foto_url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome do artista é obrigatório.',
        ];
    }
}

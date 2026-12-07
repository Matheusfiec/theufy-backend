<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArtistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['sometimes', 'required', 'string', 'min:2', 'max:150'],
            'genero' => ['nullable', 'string', 'max:80'],
            'biografia' => ['nullable', 'string'],
            'foto_url' => ['nullable', 'url', 'max:500'],
        ];
    }
}

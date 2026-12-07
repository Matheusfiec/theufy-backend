<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'artist_id' => ['sometimes', 'required', 'integer', 'exists:artists,id'],
            'titulo' => ['sometimes', 'required', 'string', 'min:1', 'max:150'],
            'ano_lancamento' => ['nullable', 'integer', 'min:1900', 'max:2030'],
            'capa' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'capa_path' => ['nullable', 'string', 'max:500'],
        ];
    }
}

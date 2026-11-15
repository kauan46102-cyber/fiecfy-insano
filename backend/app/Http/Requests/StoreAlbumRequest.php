<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'artist_id' => ['required', 'integer', 'exists:artists,id'],
            'title' => ['required', 'string', 'min:1', 'max:180'],
            'release_date' => ['required', 'date'],
            'category' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'cover_url' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'artist_id.required' => 'Selecione o artista do álbum.',
            'artist_id.exists' => 'O artista selecionado não existe.',
            'title.required' => 'O título do álbum é obrigatório.',
            'release_date.required' => 'A data de lançamento é obrigatória.',
            'cover.image' => 'A capa deve ser um arquivo de imagem válido.',
        ];
    }
}

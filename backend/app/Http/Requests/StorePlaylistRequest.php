<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlaylistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:60'],
            'is_public' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'song_ids' => ['nullable', 'array'],
            'song_ids.*' => ['integer', 'exists:songs,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome da playlist é obrigatório.',
            'cover.image' => 'A capa da playlist deve ser uma imagem válida.',
        ];
    }
}

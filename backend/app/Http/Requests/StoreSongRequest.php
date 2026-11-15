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
            'artist_id' => ['required', 'integer', 'exists:artists,id'],
            'title' => ['required', 'string', 'min:1', 'max:180'],
            'duration' => ['required', 'integer', 'min:1', 'max:7200'],
            'category' => ['nullable', 'string', 'max:60'],
            'audio' => ['required_without:audio_url', 'nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:25600'],
            'audio_url' => ['required_without:audio', 'nullable', 'string', 'max:500'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'released_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'album_id.required' => 'O álbum da música é obrigatório.',
            'artist_id.required' => 'O artista da música é obrigatório.',
            'title.required' => 'O título da música é obrigatório.',
            'duration.required' => 'A duração (em segundos) é obrigatória.',
            'audio.required_without' => 'Envie um arquivo de áudio (MP3/WAV) ou informe a URL do áudio.',
        ];
    }
}

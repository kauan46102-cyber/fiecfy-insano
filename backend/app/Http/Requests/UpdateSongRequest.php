<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'album_id' => ['sometimes', 'required', 'integer', 'exists:albums,id'],
            'artist_id' => ['sometimes', 'required', 'integer', 'exists:artists,id'],
            'title' => ['sometimes', 'required', 'string', 'min:1', 'max:180'],
            'duration' => ['sometimes', 'required', 'integer', 'min:1', 'max:7200'],
            'category' => ['nullable', 'string', 'max:60'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:25600'],
            'audio_url' => ['nullable', 'string', 'max:500'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'released_at' => ['nullable', 'date'],
        ];
    }
}

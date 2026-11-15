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
            'title' => ['sometimes', 'required', 'string', 'min:1', 'max:180'],
            'release_date' => ['sometimes', 'required', 'date'],
            'category' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'cover_url' => ['nullable', 'string', 'max:500'],
        ];
    }
}

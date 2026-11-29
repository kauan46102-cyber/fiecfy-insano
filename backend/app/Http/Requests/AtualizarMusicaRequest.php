<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarMusicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'album_id' => ['sometimes', 'required', 'integer', 'exists:albums,id'],
            'artista_id' => ['sometimes', 'required', 'integer', 'exists:artistas,id'],
            'titulo' => ['sometimes', 'required', 'string', 'max:150'],
            'duracao' => ['sometimes', 'required', 'integer', 'min:1'],
            'url_audio' => ['nullable', 'string', 'max:500'],
            'url_capa' => ['nullable', 'string', 'max:500'],
            'categoria' => ['nullable', 'string', 'max:60'],
            'total_reproducoes' => ['nullable', 'integer', 'min:0'],
            'destaque' => ['nullable', 'boolean'],
            'lancamento' => ['nullable', 'date'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg', 'max:20480'],
            'capa' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da música é obrigatório.',
            'audio.mimes' => 'O áudio precisa ser mp3, wav ou ogg.',
        ];
    }
}

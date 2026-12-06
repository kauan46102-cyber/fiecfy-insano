<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalvarMusicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'album_id' => ['required', 'integer', 'exists:albums,id'],
            'artista_id' => ['required', 'integer', 'exists:artistas,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'duracao' => ['required', 'integer', 'min:1'],
            'url_audio' => ['required_without:audio', 'string', 'max:500'],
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
            'album_id.required' => 'O álbum é obrigatório.',
            'album_id.exists' => 'O álbum informado não existe.',
            'artista_id.required' => 'O artista é obrigatório.',
            'artista_id.exists' => 'O artista informado não existe.',
            'titulo.required' => 'O título da música é obrigatório.',
            'duracao.required' => 'A duração em segundos é obrigatória.',
            'url_audio.required_without' => 'Informe o arquivo de áudio ou o caminho do áudio.',
            'audio.mimes' => 'O áudio precisa ser mp3, wav ou ogg.',
        ];
    }
}

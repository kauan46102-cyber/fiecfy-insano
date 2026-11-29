<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'artista_id' => ['sometimes', 'required', 'integer', 'exists:artistas,id'],
            'titulo' => ['sometimes', 'required', 'string', 'max:150'],
            'data_lancamento' => ['nullable', 'date'],
            'url_capa' => ['nullable', 'string', 'max:500'],
            'categoria' => ['nullable', 'string', 'max:60'],
            'descricao' => ['nullable', 'string', 'max:500'],
            'capa' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'O título do álbum é obrigatório.',
            'capa.image' => 'A capa precisa ser uma imagem.',
        ];
    }
}

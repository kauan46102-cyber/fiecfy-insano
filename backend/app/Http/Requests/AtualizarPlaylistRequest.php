<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarPlaylistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['sometimes', 'required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:500'],
            'url_capa' => ['nullable', 'string', 'max:500'],
            'categoria' => ['nullable', 'string', 'max:60'],
            'publica' => ['nullable', 'boolean'],
            'sistema' => ['nullable', 'boolean'],
            'capa' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da playlist é obrigatório.',
            'capa.image' => 'A capa precisa ser uma imagem.',
        ];
    }
}

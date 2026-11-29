<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarArtistaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['sometimes', 'required', 'string', 'max:120'],
            'genero' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:500'],
            'url_avatar' => ['nullable', 'string', 'max:500'],
            'url_banner' => ['nullable', 'string', 'max:500'],
            'ouvintes_mensais' => ['nullable', 'integer', 'min:0'],
            'verificado' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome do artista é obrigatório.',
            'avatar.image' => 'O avatar precisa ser uma imagem.',
        ];
    }
}

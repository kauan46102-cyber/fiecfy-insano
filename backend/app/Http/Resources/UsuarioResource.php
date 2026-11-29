<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'url_avatar' => $this->url_avatar ? asset('storage/'.$this->url_avatar) : null,
            'bio' => $this->bio,
            'papel' => $this->papel ?? 'ouvinte',
        ];
    }
}

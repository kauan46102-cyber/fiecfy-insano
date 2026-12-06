<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtistaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'genero' => $this->genero,
            'bio' => $this->bio,
            'url_avatar' => $this->url_avatar ? asset('storage/'.$this->url_avatar) : null,
            'url_banner' => $this->url_banner ? asset('storage/'.$this->url_banner) : null,
            'ouvintes_mensais' => $this->ouvintes_mensais,
            'verificado' => (bool) $this->verificado,
            'albums' => AlbumResource::collection($this->whenLoaded('albums')),
            'musicas' => MusicaResource::collection($this->whenLoaded('musicas')),
        ];
    }
}

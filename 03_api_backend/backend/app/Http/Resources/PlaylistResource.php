<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaylistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'url_capa' => $this->url_capa ? asset('storage/'.$this->url_capa) : null,
            'categoria' => $this->categoria,
            'publica' => (bool) $this->publica,
            'sistema' => (bool) $this->sistema,
            'total_musicas' => $this->whenCounted('musicas'),
            'musicas' => MusicaResource::collection($this->whenLoaded('musicas')),
        ];
    }
}

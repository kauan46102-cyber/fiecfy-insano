<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlbumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'data_lancamento' => $this->data_lancamento?->toDateString(),
            'data_lancamento_br' => $this->data_lancamento_br,
            'url_capa' => $this->url_capa ? asset('storage/'.$this->url_capa) : null,
            'categoria' => $this->categoria,
            'descricao' => $this->descricao,
            'artista' => new ArtistaResource($this->whenLoaded('artista')),
            'musicas' => MusicaResource::collection($this->whenLoaded('musicas')),
        ];
    }
}

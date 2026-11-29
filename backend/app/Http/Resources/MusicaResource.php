<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MusicaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'duracao' => $this->duracao,
            'duracao_formatada' => $this->duracao_formatada,
            'url_audio' => asset('storage/'.$this->url_audio),
            'url_stream' => url('/api/musicas/'.$this->id.'/audio'),
            'url_capa' => $this->url_capa ? asset('storage/'.$this->url_capa) : null,
            'categoria' => $this->categoria,
            'total_reproducoes' => $this->total_reproducoes,
            'destaque' => (bool) $this->destaque,
            'lancamento' => $this->lancamento?->toDateString(),
            'lancamento_br' => $this->lancamento?->format('d/m/Y'),
            'artista' => new ArtistaResource($this->whenLoaded('artista')),
            'album' => new AlbumResource($this->whenLoaded('album')),
        ];
    }
}

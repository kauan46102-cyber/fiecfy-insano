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
            'artist_id' => $this->artist_id,
            'title' => $this->title,
            'release_date' => $this->release_date?->format('Y-m-d'),
            'release_date_br' => $this->release_date_br,
            'cover_url' => $this->cover_url ? asset('storage/'.$this->cover_url) : null,
            'category' => $this->category,
            'description' => $this->description,
            'songs_count' => $this->songs_count ?? ($this->relationLoaded('songs') ? $this->songs->count() : null),
            'artist' => new ArtistResource($this->whenLoaded('artist')),
            'songs' => SongResource::collection($this->whenLoaded('songs')),
        ];
    }
}

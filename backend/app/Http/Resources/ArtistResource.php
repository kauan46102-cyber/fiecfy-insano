<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'genre' => $this->genre,
            'bio' => $this->bio,
            'avatar_url' => $this->avatar_url ? asset('storage/'.$this->avatar_url) : null,
            'banner_url' => $this->banner_url ? asset('storage/'.$this->banner_url) : null,
            'monthly_listeners' => $this->monthly_listeners,
            'is_verified' => (bool) $this->is_verified,
            'albums_count' => $this->whenCounted('albums'),
            'songs_count' => $this->whenCounted('songs'),
            'albums' => AlbumResource::collection($this->whenLoaded('albums')),
            'songs' => SongResource::collection($this->whenLoaded('songs')),
        ];
    }
}

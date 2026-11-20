<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'album_id' => $this->album_id,
            'artist_id' => $this->artist_id,
            'title' => $this->title,
            'duration' => $this->duration,
            'duration_formatted' => $this->duration_formatted,
            'audio_url' => $this->audio_url ? asset('storage/'.$this->audio_url) : null,
            'stream_url' => $this->audio_url ? url('/api/songs/'.$this->id.'/audio') : null,
            'cover_url' => $this->cover_url ? asset('storage/'.$this->cover_url) : null,
            'category' => $this->category,
            'plays_count' => $this->plays_count,
            'is_featured' => (bool) $this->is_featured,
            'released_at' => $this->released_at?->format('Y-m-d'),
            'released_at_br' => $this->released_at?->format('d/m/Y'),
            'artist' => new ArtistResource($this->whenLoaded('artist')),
            'album' => new AlbumResource($this->whenLoaded('album')),
        ];
    }
}

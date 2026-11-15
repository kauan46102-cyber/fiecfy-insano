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
            'user_id' => $this->user_id,
            'name' => $this->name,
            'description' => $this->description,
            'cover_url' => $this->cover_url ? asset('storage/'.$this->cover_url) : null,
            'category' => $this->category,
            'is_public' => (bool) $this->is_public,
            'is_system' => (bool) $this->is_system,
            'songs_count' => $this->songs_count ?? ($this->relationLoaded('songs') ? $this->songs->count() : 0),
            'total_duration' => $this->relationLoaded('songs') ? $this->songs->sum('duration') : 0,
            'deleted_at' => $this->deleted_at?->format('d/m/Y H:i'),
            'user' => new UserResource($this->whenLoaded('user')),
            'songs' => SongResource::collection($this->whenLoaded('songs')),
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Song extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'album_id',
        'artist_id',
        'title',
        'duration',
        'audio_url',
        'cover_url',
        'category',
        'plays_count',
        'is_featured',
        'released_at',
    ];

    protected $appends = ['duration_formatted'];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'plays_count' => 'integer',
            'is_featured' => 'boolean',
            'released_at' => 'date',
        ];
    }

    protected function durationFormatted(): Attribute
    {
        return Attribute::make(
            get: function () {
                $seconds = max(0, (int) $this->duration);
                $minutes = intdiv($seconds, 60);
                $remaining = $seconds % 60;

                return sprintf('%02d:%02d', $minutes, $remaining);
            },
        );
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class, 'playlist_song')
            ->withPivot('position', 'added_at')
            ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Album extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'artist_id',
        'title',
        'release_date',
        'cover_url',
        'category',
        'description',
    ];

    protected $appends = ['release_date_br'];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value,
            set: fn (string $value) => mb_strtoupper(trim($value), 'UTF-8'),
        );
    }

    protected function releaseDateBr(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->release_date ? $this->release_date->format('d/m/Y') : null,
        );
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
}

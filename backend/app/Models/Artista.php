<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artista extends Model
{
    use HasFactory, SoftDeletes;

    public const CREATED_AT = 'criado_em';

    public const UPDATED_AT = 'atualizado_em';

    public const DELETED_AT = 'excluido_em';

    protected $table = 'artistas';

    protected $fillable = [
        'nome',
        'genero',
        'bio',
        'url_avatar',
        'url_banner',
        'ouvintes_mensais',
        'verificado',
    ];

    protected function casts(): array
    {
        return [
            'ouvintes_mensais' => 'integer',
            'verificado' => 'boolean',
        ];
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'artista_id');
    }

    public function musicas(): HasMany
    {
        return $this->hasMany(Musica::class, 'artista_id');
    }
}

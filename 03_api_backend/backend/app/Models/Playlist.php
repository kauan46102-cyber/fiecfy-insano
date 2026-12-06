<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Playlist extends Model
{
    use HasFactory, SoftDeletes;

    public const CREATED_AT = 'criado_em';

    public const UPDATED_AT = 'atualizado_em';

    public const DELETED_AT = 'excluido_em';

    protected $table = 'playlists';

    protected $fillable = [
        'usuario_id',
        'nome',
        'descricao',
        'url_capa',
        'categoria',
        'publica',
        'sistema',
    ];

    protected function casts(): array
    {
        return [
            'publica' => 'boolean',
            'sistema' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function musicas(): BelongsToMany
    {
        return $this->belongsToMany(Musica::class, 'playlist_musica', 'playlist_id', 'musica_id')
            ->withPivot('posicao', 'adicionada_em')
            ->orderByPivot('posicao')
            ->withTimestamps('criado_em', 'atualizado_em');
    }
}

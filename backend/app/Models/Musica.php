<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Musica extends Model
{
    use HasFactory, SoftDeletes;

    public const CREATED_AT = 'criado_em';

    public const UPDATED_AT = 'atualizado_em';

    public const DELETED_AT = 'excluido_em';

    protected $table = 'musicas';

    protected $fillable = [
        'album_id',
        'artista_id',
        'titulo',
        'duracao',
        'url_audio',
        'url_capa',
        'categoria',
        'total_reproducoes',
        'destaque',
        'lancamento',
    ];

    protected $appends = ['duracao_formatada'];

    protected function casts(): array
    {
        return [
            'duracao' => 'integer',
            'total_reproducoes' => 'integer',
            'destaque' => 'boolean',
            'lancamento' => 'date',
        ];
    }

    protected function duracaoFormatada(): Attribute
    {
        return Attribute::make(
            get: function () {
                $segundos = max(0, (int) $this->duracao);
                $minutos = intdiv($segundos, 60);
                $resto = $segundos % 60;

                return sprintf('%02d:%02d', $minutos, $resto);
            },
        );
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class, 'album_id');
    }

    public function artista(): BelongsTo
    {
        return $this->belongsTo(Artista::class, 'artista_id');
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class, 'playlist_musica', 'musica_id', 'playlist_id')
            ->withPivot('posicao', 'adicionada_em')
            ->withTimestamps('criado_em', 'atualizado_em');
    }
}

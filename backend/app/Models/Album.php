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

    public const CREATED_AT = 'criado_em';

    public const UPDATED_AT = 'atualizado_em';

    public const DELETED_AT = 'excluido_em';

    protected $table = 'albums';

    protected $fillable = [
        'artista_id',
        'titulo',
        'data_lancamento',
        'url_capa',
        'categoria',
        'descricao',
    ];

    protected $appends = ['data_lancamento_br'];

    protected function casts(): array
    {
        return [
            'data_lancamento' => 'date',
        ];
    }

    protected function titulo(): Attribute
    {
        return Attribute::make(
            get: fn (?string $valor) => $valor,
            set: fn (string $valor) => mb_strtoupper(trim($valor), 'UTF-8'),
        );
    }

    protected function dataLancamentoBr(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->data_lancamento ? $this->data_lancamento->format('d/m/Y') : null,
        );
    }

    public function artista(): BelongsTo
    {
        return $this->belongsTo(Artista::class, 'artista_id');
    }

    public function musicas(): HasMany
    {
        return $this->hasMany(Musica::class, 'album_id');
    }
}

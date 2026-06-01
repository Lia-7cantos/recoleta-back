<?php

namespace App\Models;

use App\Models\Concerns\TracksChamadoHistorico;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chamado extends Model
{
    use HasFactory;
    use TracksChamadoHistorico;

    public const STATUS_DISPONIVEL = 'disponivel';
    public const STATUS_ACEITO = 'aceito';
    public const STATUS_RECUSADO = 'recusado';
    public const STATUS_FINALIZADO = 'finalizado';
    public const STATUS_CANCELADO = 'cancelado';

    protected $fillable = [
        'gerador_id',
        'catador_id',
        'titulo',
        'descricao',
        'material',
        'peso',
        'endereco',
        'foto',
        'status',
        'data_coleta',
    ];

    protected $casts = [
        'peso' => 'decimal:2',
        'data_coleta' => 'datetime',
    ];

    public function scopeDisponiveis($query)
    {
        return $query->where('status', self::STATUS_DISPONIVEL);
    }

    public function scopeParaUser($query, User $user)
    {
        if ($user->role === 'admin') {
            return $query;
        }

        if ($user->role === 'catador') {
            return $query->where('catador_id', $user->id);
        }

        return $query->where('gerador_id', $user->id);
    }

    public function gerador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gerador_id');
    }

    public function catador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'catador_id');
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(Historico::class);
    }

    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class);
    }

    public function podeSerAceito(): bool
    {
        return $this->status === self::STATUS_DISPONIVEL && is_null($this->catador_id);
    }

    public function podeSerCriadoPor(User $user): bool
    {
        return $user->isGerador();
    }

    public function podeSerAceitoPor(User $user): bool
    {
        return $user->isCatador();
    }

    public function podeSerAvaliadoPor(User $user): bool
    {
        return $user->isGerador();
    }
}
<?php

namespace App\Models;

use App\Models\Chamado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avaliacao extends Model
{
    use HasFactory;

    protected $table = 'avaliacoes';

    protected $fillable = [
        'chamado_id',
        'gerador_id',
        'catador_id',
        'nota',
        'comentario',
    ];

    protected $casts = [
        'nota' => 'integer',
    ];

    public function chamado(): BelongsTo
    {
        return $this->belongsTo(Chamado::class);
    }

    public function gerador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gerador_id');
    }

    public function catador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'catador_id');
    }
}
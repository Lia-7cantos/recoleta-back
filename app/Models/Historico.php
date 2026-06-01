<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historico extends Model
{
    use HasFactory;

    protected $fillable = [
        'chamado_id',
        'user_id',
        'tipo_evento',
        'status_anterior',
        'status_novo',
        'descricao',
        'data_evento',
    ];

    protected $casts = [
        'data_evento' => 'datetime',
    ];

    public function chamado(): BelongsTo
    {
        return $this->belongsTo(Chamado::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
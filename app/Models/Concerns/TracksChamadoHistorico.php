<?php

namespace App\Models\Concerns;

use App\Models\Chamado;
use App\Models\Historico;
use Illuminate\Support\Facades\Auth;

/**
 * @mixin \Illuminate\Database\Eloquent\Model
 * @method static void created(callable $callback)
 * @method static void updated(callable $callback)
 */
trait TracksChamadoHistorico
{
    public static function bootTracksChamadoHistorico(): void
    {
        static::created(function (Chamado $chamado): void {
            self::registrarHistorico($chamado, 'criado', null, $chamado->status);
        });

        static::updated(function (Chamado $chamado): void {
            if ($chamado->wasChanged('status')) {
                self::registrarHistorico(
                    $chamado,
                    self::tipoEventoParaStatus((string) $chamado->status),
                    (string) $chamado->getOriginal('status'),
                    (string) $chamado->status
                );
            }
        });
    }

    protected static function registrarHistorico(Chamado $chamado, string $tipoEvento, ?string $statusAnterior, string $statusNovo): void
    {
        $userId = Auth::id() ?? $chamado->gerador_id;

        Historico::create([
            'chamado_id' => $chamado->id,
            'user_id' => $userId,
            'tipo_evento' => $tipoEvento,
            'status_anterior' => $statusAnterior,
            'status_novo' => $statusNovo,
            'descricao' => null,
            'data_evento' => now(),
        ]);
    }

    protected static function tipoEventoParaStatus(string $status): string
    {
        return match ($status) {
            Chamado::STATUS_ACEITO => 'aceito',
            Chamado::STATUS_RECUSADO => 'recusado',
            Chamado::STATUS_FINALIZADO => 'finalizado',
            Chamado::STATUS_CANCELADO => 'cancelado',
            default => 'atualizado',
        };
    }
}
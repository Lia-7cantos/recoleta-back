<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Historico;
use App\Models\User;
use Illuminate\Http\Request;

class HistoricoController extends Controller
{
    public function listHistorico(Request $request)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null,
            ], 401);
        }

        $historico = Historico::with(['chamado', 'user'])
            ->where('user_id', $user->id)
            ->orderByDesc('data_evento')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Histórico do usuário',
            'data' => $historico->map(function ($item) {
                return [
                    'id' => $item->id,
                    'tipo_evento' => $item->tipo_evento,
                    'status_anterior' => $item->status_anterior,
                    'status_novo' => $item->status_novo,
                    'status' => $item->status_novo,
                    'data' => $item->data_evento?->toIso8601String(),
                    'coleta' => $item->chamado?->titulo,
                    'gerador' => $item->chamado?->gerador ? [
                        'id' => $item->chamado->gerador->id,
                        'nome' => $item->chamado->gerador->nome,
                    ] : null,
                    'catador' => $item->chamado?->catador ? [
                        'id' => $item->chamado->catador->id,
                        'nome' => $item->chamado->catador->nome,
                    ] : null,
                ];
            }),
        ], 200);
    }
}

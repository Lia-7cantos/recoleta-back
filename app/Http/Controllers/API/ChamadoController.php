<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Chamado;
use App\Models\Historico;
use App\Models\Avaliacao;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChamadoController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();

        if ($user->role === 'gerador') {
            $chamados = Chamado::with(['gerador', 'catador', 'avaliacao'])
                ->where('gerador_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        } elseif ($user->role === 'catador') {
            $chamados = Chamado::with(['gerador', 'catador', 'avaliacao'])
                ->where('catador_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $chamados = Chamado::with(['gerador', 'catador', 'avaliacao'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return response()->json([
            'status' => true,
            'message' => 'Chamados recuperados com sucesso',
            'data' => $chamados
        ]);
    }

    public function disponiveis(): JsonResponse
    {
        $chamados = Chamado::with(['gerador', 'catador', 'avaliacao'])
            ->where('status', 'disponivel')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Chamados disponíveis',
            'data' => $chamados
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:150',
            'descricao' => 'nullable|string',
            'material' => 'required|string|max:120',
            'peso' => 'nullable|numeric|min:0',
            'endereco' => 'required|string|max:255',
            'foto' => 'nullable|string|max:255',
            'data_coleta' => 'nullable|date'
        ]);

        $user = Auth::user();

        if ($user->role !== 'gerador') {
            return response()->json([
                'status' => false,
                'message' => 'Apenas geradores podem criar chamados'
            ], 403);
        }

        $chamado = Chamado::create([
            'gerador_id' => $user->id,
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'material' => $request->material,
            'peso' => $request->peso,
            'endereco' => $request->endereco,
            'foto' => $request->foto,
            'data_coleta' => $request->data_coleta,
            'status' => 'disponivel'
        ]);

        Historico::create([
            'chamado_id' => $chamado->id,
            'user_id' => $user->id,
            'tipo_evento' => 'criado',
            'status_novo' => 'disponivel',
            'descricao' => 'Chamado criado pelo gerador',
            'data_evento' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Chamado criado com sucesso',
            'data' => $chamado->load(['gerador', 'catador', 'avaliacao'])
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $chamado = Chamado::with(['gerador', 'catador', 'avaliacao'])->findOrFail($id);

        $user = Auth::user();
        if ($user->role !== 'admin' && $chamado->gerador_id !== $user->id && $chamado->catador_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Você não tem permissão para visualizar este chamado'
            ], 403);
        }

        return response()->json([
            'status' => true,
            'message' => 'Chamado recuperado com sucesso',
            'data' => $chamado
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $chamado = Chamado::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $chamado->gerador_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Você não tem permissão para editar este chamado'
            ], 403);
        }

        if ($chamado->status !== 'disponivel') {
            return response()->json([
                'status' => false,
                'message' => 'Apenas chamados disponíveis podem ser editados'
            ], 409);
        }

        $request->validate([
            'titulo' => 'sometimes|string|max:150',
            'descricao' => 'nullable|string',
            'material' => 'sometimes|string|max:120',
            'peso' => 'nullable|numeric|min:0',
            'endereco' => 'sometimes|string|max:255',
            'foto' => 'nullable|string|max:255',
            'data_coleta' => 'nullable|date'
        ]);

        $chamado->update($request->only(['titulo', 'descricao', 'material', 'peso', 'endereco', 'foto', 'data_coleta']));

        return response()->json([
            'status' => true,
            'message' => 'Chamado atualizado com sucesso',
            'data' => $chamado->load(['gerador', 'catador', 'avaliacao'])
        ]);
    }

    public function cancelar(int $id): JsonResponse
    {
        $chamado = Chamado::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $chamado->gerador_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Você não tem permissão para cancelar este chamado'
            ], 403);
        }

        if ($chamado->status !== 'disponivel') {
            return response()->json([
                'status' => false,
                'message' => 'Este chamado já foi aceito por um catador e não pode ser cancelado'
            ], 409);
        }

        $statusAnterior = $chamado->status;
        $chamado->status = 'cancelado';
        $chamado->save();

        Historico::create([
            'chamado_id' => $chamado->id,
            'user_id' => $user->id,
            'tipo_evento' => 'cancelado',
            'status_anterior' => $statusAnterior,
            'status_novo' => 'cancelado',
            'descricao' => 'Chamado cancelado pelo gerador',
            'data_evento' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Chamado cancelado com sucesso',
            'data' => $chamado
        ]);
    }

    public function aceitar(int $id): JsonResponse
    {
        $chamado = Chamado::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'catador') {
            return response()->json([
                'status' => false,
                'message' => 'Apenas catadores podem aceitar chamados'
            ], 403);
        }

        if ($chamado->status !== 'disponivel') {
            return response()->json([
                'status' => false,
                'message' => 'Este chamado não está mais disponível'
            ], 409);
        }

        $statusAnterior = $chamado->status;
        $chamado->catador_id = $user->id;
        $chamado->status = 'aceito';
        $chamado->save();

        Historico::create([
            'chamado_id' => $chamado->id,
            'user_id' => $user->id,
            'tipo_evento' => 'aceito',
            'status_anterior' => $statusAnterior,
            'status_novo' => 'aceito',
            'descricao' => 'Chamado aceito pelo catador',
            'data_evento' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Chamado aceito com sucesso',
            'data' => $chamado->load(['gerador', 'catador', 'avaliacao'])
        ]);
    }

    public function recusar(int $id): JsonResponse
    {
        $chamado = Chamado::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'catador') {
            return response()->json([
                'status' => false,
                'message' => 'Apenas catadores podem recusar chamados'
            ], 403);
        }

        $statusAnterior = $chamado->status;
        $chamado->status = 'recusado';
        $chamado->save();

        Historico::create([
            'chamado_id' => $chamado->id,
            'user_id' => $user->id,
            'tipo_evento' => 'recusado',
            'status_anterior' => $statusAnterior,
            'status_novo' => 'recusado',
            'descricao' => 'Chamado recusado pelo catador',
            'data_evento' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Chamado recusado com sucesso',
            'data' => $chamado
        ]);
    }

    public function avaliar(Request $request, int $id): JsonResponse
    {
        $chamado = Chamado::findOrFail($id);
        $user = Auth::user();

        // Verifica se é o Gerador dono do chamado OU se é o Catador que pegou o chamado
        $isGeradorValido = $user->role === 'gerador' && $chamado->gerador_id === $user->id;
        $isCatadorValido = $user->role === 'catador' && $chamado->catador_id === $user->id;

        if (!$isGeradorValido && !$isCatadorValido) {
            return response()->json([
                'status' => false,
                'message' => 'Apenas o gerador ou o catador associado a este chamado podem avaliar'
            ], 403);
        }

        if ($chamado->status !== 'finalizado') {
            return response()->json([
                'status' => false,
                'message' => 'Apenas chamados finalizados podem ser avaliados'
            ], 409);
        }

        // AVISO: Com a avaliação dupla, precisamos alterar a tabela para não bloquear a segunda pessoa.
        // Temporariamente, verificaremos apenas se já existe avaliação PARA ESTE chamado (bloqueia o segundo a avaliar).
        $avaliacaoExistente = Avaliacao::where('chamado_id', $chamado->id)->first();
        if ($avaliacaoExistente) {
            return response()->json([
                'status' => false,
                'message' => 'Este chamado já foi avaliado'
            ], 409);
        }

        $request->validate([
            'nota' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string'
        ]);

        $avaliacao = Avaliacao::create([
            'chamado_id' => $chamado->id,
            'gerador_id' => $chamado->gerador_id, // Corrigido para pegar o ID do chamado
            'catador_id' => $chamado->catador_id, // Corrigido para pegar o ID do chamado
            'nota' => $request->nota,
            'comentario' => $request->comentario
        ]);

        Historico::create([
            'chamado_id' => $chamado->id,
            'user_id' => $user->id,
            'tipo_evento' => 'avaliado',
            'descricao' => 'Chamado avaliado pelo ' . $user->role, // Dinâmico
            'data_evento' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Avaliação registrada com sucesso',
            'data' => $avaliacao
        ], 201);
    }
}

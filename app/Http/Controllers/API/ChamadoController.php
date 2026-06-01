<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\AvaliacaoChamadoRequest;
use App\Http\Requests\CreateChamadoRequest;
use App\Models\Avaliacao;
use App\Models\Chamado;
use App\Models\User;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    public function listDisponiveis(Request $request)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null,
            ], 401);
        }

        $chamados = Chamado::with(['gerador', 'catador', 'avaliacoes'])
            ->disponiveis()
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Chamados disponíveis',
            'data' => $chamados->map(fn(Chamado $chamado) => $this->transformChamado($chamado, $user))->values()
        ], 200);
    }

    public function listMeusChamados(Request $request)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null,
            ], 401);
        }

        $query = Chamado::with(['gerador', 'catador', 'avaliacoes'])
            ->paraUser($user)
            ->orderByDesc('created_at');

        return response()->json([
            'status' => true,
            'message' => 'Meus chamados',
            'data' => $query->get()->map(fn(Chamado $chamado) => $this->transformChamado($chamado, $user))->values()
        ], 200);
    }

    public function getChamado(Request $request, int|string $id)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null,
            ], 401);
        }

        $chamado = Chamado::with(['gerador', 'catador', 'avaliacoes'])->find($id);

        if (!$chamado) {
            return response()->json([
                'status' => false,
                'message' => 'Not Found',
                'data' => null,
            ], 404);
        }

        if (!$user->isAdmin() && $chamado->gerador_id !== $user->id && $chamado->catador_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Forbidden',
                'data' => null,
            ], 403);
        }

        return response()->json([
            'status' => true,
            'message' => 'Chamado encontrado',
            'data' => $this->transformChamado($chamado, $user),
        ], 200);
    }

    public function createChamado(CreateChamadoRequest $request)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null,
            ], 401);
        }

        if (!$user->isGerador()) {
            return response()->json([
                'status' => false,
                'message' => 'Forbidden',
                'data' => null,
            ], 403);
        }

        $chamado = new Chamado();

        if (!$chamado->podeSerCriadoPor($user)) {
            return response()->json([
                'status' => false,
                'message' => 'Forbidden',
                'data' => null,
            ], 403);
        }

        $chamado = Chamado::create([
            'gerador_id' => $user->id,
            'titulo' => $request->input('titulo'),
            'descricao' => $request->input('descricao'),
            'material' => $request->input('material'),
            'peso' => $request->input('peso'),
            'endereco' => $request->input('endereco'),
            'foto' => $request->input('foto'),
            'status' => Chamado::STATUS_DISPONIVEL,
            'data_coleta' => $request->input('data_coleta'),
        ]);

        $chamado->load(['gerador', 'catador', 'avaliacoes']);

        return response()->json([
            'status' => true,
            'message' => 'Chamado criado',
            'data' => $this->transformChamado($chamado, $user),
        ], 201);
    }

    public function aceitarChamado(Request $request, int|string $id)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(['status' => false, 'message' => 'Unauthorized', 'data' => null], 401);
        }

        if (!$user->isCatador()) {
            return response()->json(['status' => false, 'message' => 'Forbidden', 'data' => null], 403);
        }

        $chamado = Chamado::find($id);

        if (!$chamado) {
            return response()->json(['status' => false, 'message' => 'Not Found', 'data' => null], 404);
        }

        if (!$chamado->podeSerAceito()) {
            return response()->json(['status' => false, 'message' => 'Chamado indisponível', 'data' => null], 409);
        }

        $chamado->catador_id = $user->id;
        $chamado->status = Chamado::STATUS_ACEITO;
        $chamado->save();

        $chamado->load(['gerador', 'catador', 'avaliacoes']);

        return response()->json([
            'status' => true,
            'message' => 'Chamado aceito',
            'data' => $this->transformChamado($chamado, $user),
        ], 200);
    }

    public function recusarChamado(Request $request, int|string $id)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(['status' => false, 'message' => 'Unauthorized', 'data' => null], 401);
        }

        if (!$user->isCatador() && !$user->isAdmin()) {
            return response()->json(['status' => false, 'message' => 'Forbidden', 'data' => null], 403);
        }

        $chamado = Chamado::find($id);

        if (!$chamado) {
            return response()->json(['status' => false, 'message' => 'Not Found', 'data' => null], 404);
        }

        if ($chamado->status !== Chamado::STATUS_DISPONIVEL) {
            return response()->json(['status' => false, 'message' => 'Chamado indisponível', 'data' => null], 409);
        }

        $chamado->catador_id = $user->id;
        $chamado->status = Chamado::STATUS_RECUSADO;
        $chamado->save();

        $chamado->load(['gerador', 'catador', 'avaliacoes']);

        return response()->json([
            'status' => true,
            'message' => 'Chamado recusado',
            'data' => $this->transformChamado($chamado, $user),
        ], 200);
    }

    public function avaliarChamado(AvaliacaoChamadoRequest $request, int|string $id)
    {
        $user = $request->user();

        if (!$user instanceof User) {
            return response()->json(['status' => false, 'message' => 'Unauthorized', 'data' => null], 401);
        }

        if (!$user->isGerador()) {
            return response()->json(['status' => false, 'message' => 'Forbidden', 'data' => null], 403);
        }

        $chamado = Chamado::find($id);

        if (!$chamado) {
            return response()->json(['status' => false, 'message' => 'Not Found', 'data' => null], 404);
        }

        if ($chamado->gerador_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['status' => false, 'message' => 'Forbidden', 'data' => null], 403);
        }

        if ($chamado->status !== Chamado::STATUS_FINALIZADO) {
            return response()->json(['status' => false, 'message' => 'Chamado ainda não finalizado', 'data' => null], 409);
        }

        if (!$chamado->catador_id) {
            return response()->json(['status' => false, 'message' => 'Chamado sem catador', 'data' => null], 422);
        }

        $avaliacao = Avaliacao::updateOrCreate(
            [
                'chamado_id' => $chamado->id,
                'gerador_id' => $user->id,
            ],
            [
                'catador_id' => $chamado->catador_id,
                'nota' => $request->input('nota'),
                'comentario' => $request->input('comentario'),
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Avaliação registrada',
            'data' => [
                'id' => $avaliacao->id,
                'chamado_id' => $avaliacao->chamado_id,
                'gerador_id' => $avaliacao->gerador_id,
                'catador_id' => $avaliacao->catador_id,
                'nota' => $avaliacao->nota,
                'comentario' => $avaliacao->comentario,
            ],
        ], 201);
    }

    private function transformChamado(Chamado $chamado, User $user): array
    {
        $chamado->loadMissing(['gerador', 'catador', 'avaliacoes']);

        $catador = $chamado->catador;
        $avaliacaoMedia = null;
        $totalAvaliacoes = 0;

        if ($catador) {
            $avaliacaoMedia = (float) ($catador->avaliacoesRecebidas()->avg('nota') ?? 0);
            $totalAvaliacoes = $catador->avaliacoesRecebidas()->count();
        }

        return [
            'id' => $chamado->id,
            'titulo' => $chamado->titulo,
            'nome' => $chamado->titulo,
            'descricao' => $chamado->descricao,
            'material' => $chamado->material,
            'peso' => $chamado->peso,
            'endereco' => $chamado->endereco,
            'local' => $chamado->endereco,
            'foto' => $chamado->foto,
            'avatar' => $chamado->foto,
            'status' => $chamado->status,
            'data' => optional($chamado->data_coleta ?? $chamado->created_at)?->toIso8601String(),
            'coleta' => optional($chamado->data_coleta ?? $chamado->created_at)?->toIso8601String(),
            'gerador' => $chamado->gerador ? [
                'id' => $chamado->gerador->id,
                'nome' => $chamado->gerador->nome,
                'email' => $chamado->gerador->email,
            ] : null,
            'catador' => $catador ? [
                'id' => $catador->id,
                'nome' => $catador->nome,
                'email' => $catador->email,
            ] : null,
            'avaliacao' => $avaliacaoMedia,
            'total_avaliacoes' => $totalAvaliacoes,
            'distancia' => null,
            'pode_avaliar' => $chamado->status === Chamado::STATUS_FINALIZADO && $user->id === $chamado->gerador_id,
        ];
    }
}

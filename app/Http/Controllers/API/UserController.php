<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => false, 'message' => 'Acesso negado.'], 403);
        }

        try {
            $users = DB::table('users')
                ->where('role', '!=', 'admin')
                ->select(
                    'id',
                    'nome',
                    'email',
                    'role as tipo',
                    DB::raw("DATE_FORMAT(created_at, '%d/%m/%Y') as cadastro"),
                    DB::raw("CASE WHEN active = 1 THEN 'ativo' ELSE 'banido' END as status")
                )
                ->get();

            $formattedUsers = $users->map(function ($user) {
                if ($user->tipo === 'catador') {
                    $user->tipo = 'coletor';
                }

                $user->feedbacksCount = DB::table('avaliacoes')
                    ->where('avaliado_id', $user->id)
                    ->count();

                $user->chamadosCount = DB::table('chamados')
                    ->where('usuario_id', $user->id)
                    ->count();

                return $user;
            });

            return response()->json([
                'status' => true,
                'data' => $formattedUsers
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function show(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => false, 'message' => 'Acesso negado.'], 403);
        }

        try {
            $user = DB::table('users')->where('id', $id)->first();

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Usuário não encontrado.'], 404);
            }

            $feedbacksCount = DB::table('avaliacoes')->where('avaliado_id', $id)->count();
            $chamadosCount = DB::table('chamados')->where('usuario_id', $id)->count();

            $feedbacks = DB::table('avaliacoes')
                ->join('users', 'avaliacoes.avaliador_id', '=', 'users.id')
                ->where('avaliacoes.avaliado_id', $id)
                ->select(
                    'avaliacoes.nota',
                    'avaliacoes.comentario',
                    DB::raw("DATE_FORMAT(avaliacoes.created_at, '%d/%m/%Y') as data"),
                    'users.nome as quem'
                )
                ->orderBy('avaliacoes.id', 'desc')
                ->take(3)
                ->get();

            $chamados = DB::table('chamados')
                ->where('usuario_id', $id)
                ->select(
                    'status',
                    DB::raw("DATE_FORMAT(created_at, '%d/%m/%Y') as data"),
                    'titulo as assunto',
                    'descricao'
                )
                ->orderBy('id', 'desc')
                ->take(3)
                ->get();

            return response()->json([
                'status' => true,
                'data' => [
                    'id' => $user->id,
                    'nome' => $user->nome,
                    'email' => $user->email,
                    'tipo' => $user->role === 'catador' ? 'coletor' : $user->role,
                    'cadastro' => date('d/m/Y', strtotime($user->created_at)),
                    'status' => $user->active ? 'ativo' : 'banido',
                    'telefone' => $user->telefone ?? 'Não informado',
                    'endereco' => $user->endereco ?? 'Não informado',
                    'feedbacksCount' => $feedbacksCount,
                    'chamadosCount' => $chamadosCount,
                    'feedbacks' => $feedbacks,
                    'chamados' => $chamados
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => false, 'message' => 'Acesso negado.'], 403);
        }

        try {
            $user = DB::table('users')->where('id', $id)->first();

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Usuário não encontrado.'], 404);
            }

            $novoStatus = $user->active ? 0 : 1;

            DB::table('users')->where('id', $id)->update(['active' => $novoStatus]);

            return response()->json([
                'status' => true,
                'message' => 'Status do usuário atualizado com sucesso.',
                'active' => $novoStatus
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => false, 'message' => 'Acesso negado.'], 403);
        }

        try {
            $deleted = DB::table('users')->where('id', $id)->delete();

            if (!$deleted) {
                return response()->json(['status' => false, 'message' => 'Usuário não encontrado.'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Usuário removido permanentemente do sistema.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Acesso negado. Apenas administradores.'
            ], 403);
        }

        try {
            $feedbacks = DB::table('avaliacoes')
                ->join('users', 'avaliacoes.avaliado_id', '=', 'users.id')
                ->select(
                    'avaliacoes.id',
                    'users.nome as usuario',
                    'users.role as tipo',
                    'avaliacoes.nota',
                    'avaliacoes.comentario',
                    DB::raw("DATE_FORMAT(avaliacoes.created_at, '%d/%m/%Y') as data"),
                    'avaliacoes.id as imgId'
                )
                ->orderBy('avaliacoes.id', 'desc')
                ->get();

            $feedbacks = $feedbacks->map(function ($fb) {
                if ($fb->tipo === 'catador') {
                    $fb->tipo = 'coletor';
                }
                return $fb;
            });

            return response()->json([
                'status' => true,
                'message' => 'Feedbacks carregados com sucesso',
                'data' => $feedbacks
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Erro ao listar feedbacks.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Acesso negado. Apenas administradores.'
            ], 403);
        }

        try {
            $deleted = DB::table('avaliacoes')->where('id', $id)->delete();

            if (!$deleted) {
                return response()->json([
                    'status' => false,
                    'message' => 'Feedback não encontrado.'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Feedback removido com sucesso.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Erro ao remover feedback.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

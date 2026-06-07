<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function usersSummary()
    {
        $rows = DB::table('users')
            ->select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get();

        $summary = [
            'admin' => 0,
            'catador' => 0,
            'gerador' => 0,
        ];

        foreach ($rows as $r) {
            $summary[$r->role] = (int) $r->total;
        }

        return response()->json([
            'status' => true,
            'message' => 'Resumo de usuários por role',
            'data' => $summary
        ], 200);
    }

    public function dashboardSummary(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Acesso negado. Apenas administradores podem visualizar estes dados.'
            ], 403);
        }

        try {
            $totalUsuarios = DB::table('users')->count();
            $totalGeradores = DB::table('users')->where('role', 'gerador')->count();
            $totalColetores = DB::table('users')->where('role', 'catador')->count();
            $contasBanidas = DB::table('users')->where('active', false)->count();
            $chamadosAbertos = DB::table('chamados')->where('status', 'pendente')->count();
            $totalFeedbacks = DB::table('avaliacoes')->count();

            return response()->json([
                'status' => true,
                'message' => 'Relatório do painel gerado com sucesso.',
                'data' => [
                    'totalUsuarios'   => $totalUsuarios,
                    'totalGeradores'  => $totalGeradores,
                    'totalColetores'  => $totalColetores,
                    'chamadosAbertos' => $chamadosAbertos,
                    'totalFeedbacks'  => $totalFeedbacks,
                    'contasBanidas'   => $contasBanidas,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Erro interno ao processar as estatísticas do painel.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

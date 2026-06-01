<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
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
}

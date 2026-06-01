<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ChamadoController;
use App\Http\Controllers\API\HistoricoController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\ReportController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class,'register']);
    Route::post('login', [AuthController::class,'login']);
    Route::post('forgot-password', [AuthController::class,'forgotPassword']);
    Route::post('verify-code', [AuthController::class,'verifyCode']);
    Route::post('reset-password', [AuthController::class,'resetPassword']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class,'logout']);
        Route::get('me', [AuthController::class,'me']);
    });
});

// Profile routes (authenticated)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('chamados/disponiveis', [ChamadoController::class,'listDisponiveis']);
    Route::get('chamados', [ChamadoController::class,'listMeusChamados']);
    Route::post('chamados', [ChamadoController::class,'createChamado']);
    Route::get('chamados/{id}', [ChamadoController::class,'getChamado']);
    Route::post('chamados/{id}/aceitar', [ChamadoController::class,'aceitarChamado']);
    Route::post('chamados/{id}/recusar', [ChamadoController::class,'recusarChamado']);
    Route::post('chamados/{id}/avaliacao', [ChamadoController::class,'avaliarChamado']);
    Route::get('historico', [HistoricoController::class,'listHistorico']);

    Route::get('profile', [ProfileController::class,'show']);
    Route::put('profile', [ProfileController::class,'update']);
    Route::delete('profile', [ProfileController::class,'destroy']);

    // User management routes
    Route::get('users', [UserController::class,'index'])->middleware('role:admin');
    Route::post('users', [UserController::class,'store'])->middleware('role:admin');
    Route::get('users/{id}', [UserController::class,'show'])->middleware('auth:sanctum');
    Route::put('users/{id}', [UserController::class,'update'])->middleware('auth:sanctum');
    Route::delete('users/{id}', [UserController::class,'destroy'])->middleware('role:admin');

    // Reports
    Route::get('reports/users-summary', [ReportController::class,'usersSummary'])->middleware('role:admin');
});

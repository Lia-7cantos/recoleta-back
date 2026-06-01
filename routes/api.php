<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ChamadoController;
use App\Http\Controllers\API\HistoricoController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ReportController;

// Rotas públicas
Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('auth/verify-code', [AuthController::class, 'verifyCode']);
Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    
    Route::get('profile', [ProfileController::class, 'show']);
    Route::put('profile', [ProfileController::class, 'update']);
    Route::delete('profile', [ProfileController::class, 'destroy']);
    
    Route::get('chamados/disponiveis', [ChamadoController::class, 'listDisponiveis']);
    Route::get('chamados', [ChamadoController::class, 'listMeusChamados']);
    Route::post('chamados', [ChamadoController::class, 'createChamado']);
    Route::get('chamados/{id}', [ChamadoController::class, 'getChamado']);
    Route::post('chamados/{id}/aceitar', [ChamadoController::class, 'aceitarChamado']);
    Route::post('chamados/{id}/recusar', [ChamadoController::class, 'recusarChamado']);
    Route::post('chamados/{id}/avaliacao', [ChamadoController::class, 'avaliarChamado']);
    
    Route::get('historico', [HistoricoController::class, 'listHistorico']);
    
    Route::get('users', [UserController::class, 'index'])->middleware('role:admin');
    Route::post('users', [UserController::class, 'store'])->middleware('role:admin');
    Route::get('users/{id}', [UserController::class, 'show']);
    Route::put('users/{id}', [UserController::class, 'update']);
    Route::delete('users/{id}', [UserController::class, 'destroy'])->middleware('role:admin');
    
    Route::get('reports/users-summary', [ReportController::class, 'usersSummary'])->middleware('role:admin');
});

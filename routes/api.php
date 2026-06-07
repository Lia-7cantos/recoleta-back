<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ChamadoController;
use App\Http\Controllers\API\HistoricoController;
use App\Http\Controllers\API\ReportController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/verify-code', [AuthController::class, 'verifyCode']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);

    Route::apiResource('users', UserController::class);

    Route::get('/chamados/disponiveis', [ChamadoController::class, 'disponiveis']);
    Route::get('/chamados', [ChamadoController::class, 'index']);
    Route::post('/chamados', [ChamadoController::class, 'store']);
    Route::get('/chamados/{id}', [ChamadoController::class, 'show']);
    Route::put('/chamados/{id}', [ChamadoController::class, 'update']);
    Route::post('/chamados/{id}/cancelar', [ChamadoController::class, 'cancelar']);
    Route::post('/chamados/{id}/aceitar', [ChamadoController::class, 'aceitar']);
    Route::post('/chamados/{id}/recusar', [ChamadoController::class, 'recusar']);
    Route::post('/chamados/{id}/avaliacao', [ChamadoController::class, 'avaliar']);

    Route::get('/historico', [HistoricoController::class, 'index']);

    Route::get('/reports/users-summary', [ReportController::class, 'usersSummary']);

    Route::get('/reports/dashboard-summary', [ReportController::class, 'dashboardSummary']);

    Route::get('/admin/feedbacks', [\App\Http\Controllers\API\FeedbackController::class, 'index']);
    Route::delete('/admin/feedbacks/{id}', [\App\Http\Controllers\API\FeedbackController::class, 'destroy']);
});

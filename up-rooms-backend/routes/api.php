<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SalleController;
use App\Http\Controllers\Api\CoursController;
use App\Http\Controllers\Api\IaChatController;
use App\Http\Controllers\Api\IaGenerationController;
use App\Http\Controllers\Api\GroupeController;
use App\Http\Controllers\Api\EntiteController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\PlanningController;


// ─── ROUTES PUBLIQUES ───
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// ─── ROUTES PROTÉGÉES ───
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Salles
    Route::get('/salles', [SalleController::class, 'index']);
    Route::get('/salles/{code}', [SalleController::class, 'show']);
    Route::post('/salles', [SalleController::class, 'store']);
    Route::put('/salles/{id}', [SalleController::class, 'update']);
    Route::delete('/salles/{id}', [SalleController::class, 'destroy']);

    // Cours
    Route::get('/cours', [CoursController::class, 'index']);
    Route::get('/cours/{code}', [CoursController::class, 'show']);

    // ─── MODULE IA ───
    // Chat
    Route::get('/ia/conversations', [IaChatController::class, 'conversations']);
    Route::get('/ia/conversations/{id}', [IaChatController::class, 'show']);
    Route::post('/ia/chat', [IaChatController::class, 'chat']);

    // Génération
    Route::get('/ia/generations', [IaGenerationController::class, 'index']);
    Route::post('/ia/generate', [IaGenerationController::class, 'generate']);
    Route::get('/ia/generations/{id}', [IaGenerationController::class, 'show']);

 

Route::get('/groupes', [GroupeController::class, 'index']); // Dans le groupe

// ... à l'intérieur du groupe protégé
Route::get('/entites', [EntiteController::class, 'index']);

Route::get('/export/salles/pdf', [ExportController::class, 'sallesPdf']);
});

Route::post('/import/groupes', [ImportController::class, 'importGroupes']);

Route::get('/plannings', [PlanningController::class, 'index']);

Route::get('/export/planning/pdf', [ExportController::class, 'planningPdf']);

Route::post('/plannings/generate', [PlanningController::class, 'generate']);
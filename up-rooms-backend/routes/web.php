<?php

use App\Http\Controllers\Admin\ConflitController;
use App\Http\Controllers\Admin\CoursController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EntiteController;
use App\Http\Controllers\Admin\EquipementController;
use App\Http\Controllers\Admin\GroupeController;
use App\Http\Controllers\Admin\HistoriqueController;
use App\Http\Controllers\Admin\IaControlController;
use App\Http\Controllers\Admin\PlanningController;
use App\Http\Controllers\Admin\SalleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\ExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'dashboard.access',
])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        // Salles
        Route::get('/salles', [SalleController::class, 'index'])->name('salles.index');
        Route::post('/salles', [SalleController::class, 'store'])->name('salles.store');
        Route::put('/salles/{salle}', [SalleController::class, 'update'])->name('salles.update');
        Route::patch('/salles/{salle}/statut', [SalleController::class, 'updateStatus'])->name('salles.statut');
        Route::delete('/salles/{salle}', [SalleController::class, 'destroy'])->name('salles.destroy');

        // Entités
        Route::get('/entites', [EntiteController::class, 'index'])->name('entites.index');
        Route::post('/entites', [EntiteController::class, 'store'])->name('entites.store');
        Route::put('/entites/{entite}', [EntiteController::class, 'update'])->name('entites.update');
        Route::delete('/entites/{entite}', [EntiteController::class, 'destroy'])->name('entites.destroy');

        // Groupes
        Route::get('/groupes', [GroupeController::class, 'index'])->name('groupes.index');
        Route::post('/groupes', [GroupeController::class, 'store'])->name('groupes.store');
        Route::put('/groupes/{groupe}', [GroupeController::class, 'update'])->name('groupes.update');
        Route::delete('/groupes/{groupe}', [GroupeController::class, 'destroy'])->name('groupes.destroy');
        Route::post('/groupes/import', [GroupeController::class, 'importCsv'])->name('groupes.import');

        // Cours
        Route::get('/cours', [CoursController::class, 'index'])->name('cours.index');
        Route::post('/cours', [CoursController::class, 'store'])->name('cours.store');
        Route::put('/cours/{cour}', [CoursController::class, 'update'])->name('cours.update');
        Route::delete('/cours/{cour}', [CoursController::class, 'destroy'])->name('cours.destroy');

        // Plannings
        Route::get('/plannings', [PlanningController::class, 'index'])->name('plannings.index');
        Route::post('/plannings', [PlanningController::class, 'store'])->name('plannings.store');
        Route::put('/plannings/{planning}', [PlanningController::class, 'update'])->name('plannings.update');
        Route::delete('/plannings/{planning}', [PlanningController::class, 'destroy'])->name('plannings.destroy');
        Route::post('/plannings/generate', [PlanningController::class, 'generate'])->name('plannings.generate');

        // Conflits
        Route::get('/conflits', [ConflitController::class, 'index'])->name('conflits.index');
        Route::post('/conflits', [ConflitController::class, 'store'])->name('conflits.store');
        Route::post('/conflits/scan', [ConflitController::class, 'scan'])->name('conflits.scan');
        Route::patch('/conflits/{conflit}/resolve', [ConflitController::class, 'resolve'])->name('conflits.resolve');
        Route::patch('/conflits/{conflit}/ignore', [ConflitController::class, 'ignore'])->name('conflits.ignore');
        Route::patch('/conflits/{conflit}/reopen', [ConflitController::class, 'reopen'])->name('conflits.reopen');
        Route::delete('/conflits/{conflit}', [ConflitController::class, 'destroy'])->name('conflits.destroy');

        // Équipements
        Route::get('/equipements', [EquipementController::class, 'index'])->name('equipements.index');
        Route::post('/equipements', [EquipementController::class, 'store'])->name('equipements.store');
        Route::put('/equipements/{equipement}', [EquipementController::class, 'update'])->name('equipements.update');
        Route::delete('/equipements/{equipement}', [EquipementController::class, 'destroy'])->name('equipements.destroy');

        // Utilisateurs
        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store');
        Route::put('/utilisateurs/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/utilisateurs/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // IA & Générations
        Route::get('/ia', [IaControlController::class, 'index'])->name('ia.index');
        Route::post('/ia/generate', [IaControlController::class, 'launchGeneration'])->name('ia.generate');
        Route::delete('/ia/conversations/{conversation}', [IaControlController::class, 'destroyConversation'])->name('ia.conversations.destroy');

        // Historique
        Route::get('/historiques', [HistoriqueController::class, 'index'])->name('historiques.index');
        Route::delete('/historiques/clear', [HistoriqueController::class, 'clear'])->name('historiques.clear');

        // Exports PDF authentifiés depuis le dashboard
        Route::get('/exports/salles/pdf', [ExportController::class, 'sallesPdf'])->name('exports.salles.pdf');
        Route::get('/exports/planning/pdf', [ExportController::class, 'planningPdf'])->name('exports.planning.pdf');
    });
});

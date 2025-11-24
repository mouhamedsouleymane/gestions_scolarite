<?php

use App\Http\Controllers\BulletinController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/inscriptions/{inscription}/semestres/{semestre}/matieres', [BulletinController::class, 'getMatieresByInscription']);
    // API routes for notes
    Route::get('api/inscriptions/{inscription}/semestres/{semestre}/matieres', 
        [NoteController::class, 'getMatieres'])->name('api.inscriptions.matieres');

});
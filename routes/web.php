<?php

use App\Http\Controllers\OffreEmploiController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\Admin\OffreEmploiController as AdminOffreEmploiController;
use App\Http\Controllers\Admin\CandidatureOffreController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/emplois');

// Espace public 
Route::get('/emplois', [OffreEmploiController::class, 'index'])->name('emplois.index');
Route::get('/emplois/{offreEmploi}', [OffreEmploiController::class, 'show'])->name('emplois.show');

Route::get('/emplois/{offreEmploi}/postuler', [CandidatureController::class, 'create'])->name('candidatures.create');
Route::post('/emplois/{offreEmploi}/postuler', [CandidatureController::class, 'store'])->name('candidatures.store');

// Espace admin 
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/offres/{offreEmploi}/candidatures', [CandidatureOffreController::class, 'index'])
        ->name('offres.candidatures.index');

    Route::get('/candidatures/{candidature}/cv', [CandidatureOffreController::class, 'downloadCv'])
        ->name('candidatures.cv');

    Route::resource('offres', AdminOffreEmploiController::class)
        ->parameters(['offres' => 'offreEmploi'])
        ->except(['show']);
});

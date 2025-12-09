<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormulairesController;
use App\Http\Controllers\UtilisateursController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccueilController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/formulaire/index', [FormulairesController::class, 'index'])->name('template.PageFormulaire');
Route::get('/login/index', [AuthController::class, 'index'])->name('template.Login');
Route::get('/accueil', [AccueilController::class, 'index'])->name('template.PageAccueil');
//ROUTES POUR LES UTILISATEURS
Route::resource('utilisateurs', UtilisateursController::class)->except(['destroy']);
//ROUTES POUR LES FORMULAIRES
Route::resource('formulaires', FormulairesController::class)->except(['destroy']);;

//Route::post('/formulaire/ajouter', [FormulairesController::class, 'ajouter'])->name('formulaire.ajouter');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormulairesController;
use App\Http\Controllers\UtilisateursController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccueilController;


Route::get('/', function () {
    return view('welcome');
});



//ROUTES POUR LES UTILISATEURS
Route::middleware(['auth', 'role:Directeur'])->group(function () {
Route::resource('utilisateurs', UtilisateursController::class)->except(['destroy']);
});


Route::middleware(['auth', 'nocache'])->group(function () {
//ROUTES POUR LES FORMULAIRES
Route::middleware(['auth', 'role:Directeur,Manager,Agent'])->group(function () {

Route::resource('formulaires', FormulairesController::class)->except(['destroy']);
Route::get('/formulaire/index', [FormulairesController::class, 'index'])->name('template.PageFormulaire');
Route::get('/accueil', [AccueilController::class, 'index'])->name('template.PageAccueil');
});

});

/* ************ ROUTES DES MIDDLEWARES ET AUTHENTIFICATION ********** */
Route::middleware('guest')->group(function () {
    Route::get('/login/index', [AuthController::class, 'index'])->name('template.login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* *****route génération pdf******* */
Route::get('/formulaires/{id}/pdf', [FormulairesController::class, 'pdf'])->name('formulaires.pdf');

/* ******route génération excel */
Route::get('/formulaires/{id}/excel',[FormulairesController::class, 'exportExcel'])->name('formulaires.excel');


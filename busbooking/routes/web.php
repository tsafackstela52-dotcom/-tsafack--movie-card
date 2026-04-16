<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationUserController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Administrateur;
use App\Models\voyageurs;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view("welcome");
});
// DECONNEXION
Route::post('/deconnexion',[AuthController::class,'deconnexion'])->name('deconnexion');
// page d'accueil
Route::get('/accueil', [AuthController::class, 'accueil'])->name('accueil');


    Route::get('/mon-compte/modifier', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/mon-compte/modifier', [ProfileController::class, 'update'])
        ->name('profile.update');

;
// route vers la page mon compte

    Route::get('/mon-compte', [ProfileController::class, 'index'])
        ->name('profile')->middleware('auth');

;

// inscription
Route::get('/inscription', [AuthController::class, 'showRegister']);
Route::post('/inscription', [AuthController::class, 'inscription'])->name('inscription');
// connexion
Route::get('/connexion', [AuthController::class, 'connexion'])->name('connexion');
Route::post('/connexion', [AuthController::class, 'login'])->name('login');
//    dashboards
Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard')->middleware('auth');
Route::get('/admin', [AuthController::class, 'adminDashboard'])->name('admin.dashboard')->middleware('auth');

Route::get('/voyageur/dashboard', [AuthController::class, 'voyageurDashboard'])->name('voyageur.dashboard');
// RECHERCHE DES TRAJETS CORRESPONDANTS
Route::get('/recherche-trajet', [TrajetController::class, 'recherche'])->name('trajets-recherche')->middleware('auth');
// route des resultats des trajets
Route::get('/reserver-trajet', [TrajetController::class, 'reserver'])->name('reservation.reserver');
// route pour la confirmation de la reservation
Route::get('/reservation-confirmation/{id}', [ReservationController::class,'confirmation'])->name('reservation.confirmation');
// route de traitement de rechreche
Route::get('/recherche',[TrajetController::class,'search'])->name('search')->middleware('auth');
// route d'affichange de la page de la page de recherche
Route::get('/formulaire',[ReservationController::class,'formulaire'])->name('formulaire')->middleware('auth');
// traiter le formulaire

// CREER LA ROUTE DE RESERVATION
Route::get('/reservation', [ReservationController::class, 'create'])->name('reservation.create');
// route pour annuler une reservation
Route::post('/reservation/{id}/annuler', [ReservationController::class, 'annuler'])
    ->name('reservation.annuler');
// creer la route pour stocker la reservation
Route::post('/reservation/store', [ReservationController::class, 'store'])->name('reservation.store');
// afficher le ticket de reservation
Route::get('/reservation/{id}/ticket', [ReservationController::class, 'ticket'])->name('reservation.ticket');
// AFFicher toutes les reservations d'un utilisateur connecté
Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index')
// ->middleware('auth')
    ;
    // definir la vue de creation d'un trajet
    Route::get('/trajet/create',[TrajetController::class,'create'])->name('trajet.create');
    // creation d'un bus
    Route::get('/bus/create',[BusController::class,'create'])->name('bus.create');
    //
    Route::post('/bus/create',[BusController::class,'store'])->name('bus.store');
    Route::get('/bus',[BusController::class,'index'])->name('bus.index');
    Route::get('/bus/{bus}/edit', [BusController::class, 'edit'])->name('bus.edit');
Route::put('/bus/{bus}', [BusController::class, 'update'])->name('bus.update');
Route::delete('/bus/{bus}', [BusController::class, 'destroy'])->name('bus.destroy');
    // creer un trajet
    Route::get('/trajet/create',[TrajetController::class,'store'])->name('trajet.store');
Route::get('/bonjour',[ReservationController::class,'bonjour']);
// afficher la page d_a propos
Route::get('/propos',[TrajetController::class,'propos'])->name('propos');
// AFFICHER LA PAGE DE CONTACT
Route::get('/contact',[TrajetController::class,'contact'])->name('contact');
Route::middleware(['auth'])->group(function() {
    Route::get('/admin/trajets', [TrajetController::class, 'index'])->name('admin.trajets.index');
    Route::get('/admin/trajets/create', [TrajetController::class, 'create'])->name('admin.trajets.create');
    Route::post('/admin/trajets', [TrajetController::class, 'store'])->name('admin.trajets.store');
    Route::get('/admin/trajets/{id}/edit', [TrajetController::class, 'edit'])->name('admin.trajets.edit');
    Route::put('/admin/trajets/{id}', [TrajetController::class, 'update'])->name('admin.trajets.update');
    Route::delete('/admin/trajets/{id}', [TrajetController::class, 'destroy'])->name('admin.trajets.destroy');
});


// Afficher la liste des réservations (admin ou utilisateur)
Route::get('/reservations', [ReservationUserController::class, 'index'])->name('reservation.user.index');

    // Annuler une réservation
    Route::put('/reservations/{reservation}/cancel', [ReservationUserController::class, 'cancel'])
        ->name('admin.reservations.cancel');

Route::prefix('admin')->group(function () {

    Route::get('/users', [AdminUserController::class, 'index'])
        ->name('admin.users.index');

    Route::put('/users/{user}/block', [AdminUserController::class, 'block'])
        ->name('admin.users.block');

    Route::put('/users/{user}/unblock', [AdminUserController::class, 'unblock'])
        ->name('admin.users.unblock');
});
Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])
    ->name('admin.users.destroy');

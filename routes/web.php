
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AppareilController;
use App\Http\Controllers\ReparationController;
use App\Models\Reparation;
use App\Http\Controllers\PaiementController;
// Page d'accueil
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Routes pour les visiteurs non connectés
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
});

// Routes accessibles uniquement aux utilisateurs connectés
Route::middleware('auth')->group(function () {

    // Menu principal
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Gestion des clients
    Route::resource('clients', ClientController::class);

    // Gestion des appareils
    Route::resource('appareils', AppareilController::class);

    // Gestion des réparations
    Route::resource('reparations', ReparationController::class);

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

        Route::patch(
    '/reparations/{reparation}/statut',
    [ReparationController::class, 'updateStatut']
)->name('reparations.updateStatut');
Route::resource('paiements', PaiementController::class);
Route::get('/dashboard', function () {

    $enAttente = Reparation::where('statut', 'recu')->count();

    $enCours = Reparation::where('statut', 'en_cours')->count();

    $terminees = Reparation::where('statut', 'termine')->count();

    return view('dashboard', compact(
        'enAttente',
        'enCours',
        'terminees'
    ));

})->name('dashboard');
});

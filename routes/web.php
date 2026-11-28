<?php

use App\Http\Controllers\ChauffeurController;
use App\Http\Controllers\VehiculeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VersementController;
use App\Http\Controllers\ContratController;
use App\Http\Controllers\DepenseController;
use App\Http\Controllers\EntretienController;
use App\Http\Controllers\PanneController;
use App\Http\Controllers\DocumentVehiculeController;
use App\Http\Controllers\RapportMensuelController;
use App\Http\Controllers\DashboardController;



Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post(
        '/contrats/{contrat}/versements',
        [VersementController::class, 'store']
    )->name('contrats.versements.store');

    // Chauffeurs
    Route::get('/chauffeurs', [ChauffeurController::class, 'index'])
        ->name('chauffeurs.index');

    Route::get('/chauffeurs/create', [ChauffeurController::class, 'create'])
        ->name('chauffeurs.create');

    Route::post('/chauffeurs', [ChauffeurController::class, 'store'])
        ->name('chauffeurs.store');

    Route::get('/chauffeurs/{chauffeur}/edit', [ChauffeurController::class, 'edit'])
        ->name('chauffeurs.edit');

    Route::put('/chauffeurs/{chauffeur}', [ChauffeurController::class, 'update'])
        ->name('chauffeurs.update');

    Route::delete('/chauffeurs/{chauffeur}', [ChauffeurController::class, 'destroy'])
        ->name('chauffeurs.destroy');

    // Véhicules
    Route::get('/vehicules', [VehiculeController::class, 'index'])
        ->name('vehicules.index');

    Route::get('/vehicules/create', [VehiculeController::class, 'create'])
        ->name('vehicules.create');

    Route::post('/vehicules', [VehiculeController::class, 'store'])
        ->name('vehicules.store');

    Route::get('/vehicules/{vehicule}/edit', [VehiculeController::class, 'edit'])
        ->name('vehicules.edit');

    Route::put('/vehicules/{vehicule}', [VehiculeController::class, 'update'])
        ->name('vehicules.update');

    Route::delete('/vehicules/{vehicule}', [VehiculeController::class, 'destroy'])
        ->name('vehicules.destroy');

    // Contrats
    Route::get('/contrats', [ContratController::class, 'index'])
        ->name('contrats.index');

    Route::get('/contrats/create', [ContratController::class, 'create'])
        ->name('contrats.create');

    Route::post('/contrats', [ContratController::class, 'store'])
        ->name('contrats.store');

    Route::get('/contrats/{contrat}/edit', [ContratController::class, 'edit'])
        ->name('contrats.edit');

    Route::put('/contrats/{contrat}', [ContratController::class, 'update'])
        ->name('contrats.update');

    Route::put('/contrats/{contrat}/terminer', [ContratController::class, 'terminer'])
        ->name('contrats.terminer');

    // Versements
    Route::get('/versements', [VersementController::class, 'index'])
        ->name('versements.index');

    Route::get('/versements/create', [VersementController::class, 'create'])
        ->name('versements.create');

    Route::post('/versements', [VersementController::class, 'store'])
        ->name('versements.store');

    Route::get('/versements/prochaine-periode', [
        VersementController::class,
        'prochainePeriode',
    ])->name('versements.prochaine-periode');

    Route::get('/versements/{versement}', [VersementController::class, 'show'])
        ->whereNumber('versement')
        ->name('versements.show');

    // Dépenses
    Route::get('/depenses', [DepenseController::class, 'index'])
        ->name('depenses.index');

    Route::get('/depenses/create', [DepenseController::class, 'create'])
        ->name('depenses.create');

    Route::post('/depenses', [DepenseController::class, 'store'])
        ->name('depenses.store');

    Route::get('/depenses/{depense}/edit', [DepenseController::class, 'edit'])
        ->name('depenses.edit');

    Route::put('/depenses/{depense}', [DepenseController::class, 'update'])
        ->name('depenses.update');

    Route::delete('/depenses/{depense}', [DepenseController::class, 'destroy'])
        ->name('depenses.destroy');

    // Suivi technique
    Route::resource('pannes', PanneController::class)
        ->except(['show']);

    Route::resource('entretiens', EntretienController::class)
        ->except(['show']);

    Route::resource('documents-vehicules', DocumentVehiculeController::class)
        ->except(['show']);

    Route::get(
        '/documents-vehicules/{documents_vehicule}/photo',
        [DocumentVehiculeController::class, 'photo']
    )->name('documents-vehicules.photo');

    // Rapports
    Route::get('/rapports/mensuel', [RapportMensuelController::class, 'index'])
        ->name('rapports.mensuel');
});

require __DIR__ . '/settings.php';

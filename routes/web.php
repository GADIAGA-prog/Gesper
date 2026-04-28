<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\AgentBulkController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AstreinteController;
use App\Http\Controllers\BaseDefinitiveController;
use App\Http\Controllers\BaseSalaireController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EchelonController;
use App\Http\Controllers\EchelleController;
use App\Http\Controllers\EmploiController;
use App\Http\Controllers\FonctionController;
use App\Http\Controllers\IndiceController;
use App\Http\Controllers\LocaliteController;
use App\Http\Controllers\LogementController;
use App\Http\Controllers\Niveau1Controller;
use App\Http\Controllers\Niveau2Controller;
use App\Http\Controllers\Niveau3Controller;
use App\Http\Controllers\Niveau4Controller;
use App\Http\Controllers\PositionAdministrativeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\SortieController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\SpecifiqueHarmoniseController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\TableauIIController;
use App\Http\Controllers\TechniciteController;
use App\Http\Controllers\TypeEnseignantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ZoneController;
use App\Models\Classe;
use App\Models\Echelon;
use App\Models\Echelle;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'permission:users.manage|users.read'])->group(function () {
    Route::get('users', [UserController::class, 'index'])->name('users.index');
});

Route::middleware(['auth', 'permission:users.manage'])->group(function () {
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'permission:parametrage.access'])->group(function () {
    Route::resource('emplois', EmploiController::class)->except(['show']);
    Route::resource('fonctions', FonctionController::class)->except(['show']);
    Route::resource('type-enseignants', TypeEnseignantController::class)->except(['show']);
    Route::resource('specialites', SpecialiteController::class)->except(['show']);

    Route::get('emplois-export', [EmploiController::class, 'export'])->name('emplois.export');
    Route::post('emplois-import', [EmploiController::class, 'import'])->name('emplois.import');
    Route::get('fonctions-export', [FonctionController::class, 'export'])->name('fonctions.export');
    Route::post('fonctions-import', [FonctionController::class, 'import'])->name('fonctions.import');
    Route::get('type-enseignants-export', [TypeEnseignantController::class, 'export'])->name('type-enseignants.export');
    Route::post('type-enseignants-import', [TypeEnseignantController::class, 'import'])->name('type-enseignants.import');
    Route::get('specialites-export', [SpecialiteController::class, 'export'])->name('specialites.export');
    Route::post('specialites-import', [SpecialiteController::class, 'import'])->name('specialites.import');

    Route::post('categories/import', [CategorieController::class, 'import'])->name('categories.import');
    Route::get('categories/export', [CategorieController::class, 'export'])->name('categories.export');
    Route::resource('categories', CategorieController::class)->except(['show']);

    Route::post('echelles/import', [EchelleController::class, 'import'])->name('echelles.import');
    Route::get('echelles/export', [EchelleController::class, 'export'])->name('echelles.export');
    Route::resource('echelles', EchelleController::class)->except(['show']);

    Route::get('classes/export', [ClasseController::class, 'export'])->name('classes.export');
    Route::post('classes/import', [ClasseController::class, 'import'])->name('classes.import');
    Route::resource('classes', ClasseController::class)->except(['show']);

    Route::get('echelons/export', [EchelonController::class, 'export'])->name('echelons.export');
    Route::post('echelons/import', [EchelonController::class, 'import'])->name('echelons.import');
    Route::resource('echelons', EchelonController::class)->except(['show']);

    Route::post('indices/import', [IndiceController::class, 'import'])->name('indices.import');
    Route::get('indices/export', [IndiceController::class, 'export'])->name('indices.export');
    Route::resource('indices', IndiceController::class)->except(['show']);

    Route::post('programmes/import', [ProgrammeController::class, 'import'])->name('programmes.import');
    Route::get('programmes/export', [ProgrammeController::class, 'export'])->name('programmes.export');
    Route::resource('programmes', ProgrammeController::class)->except(['show']);

    Route::post('actions/import', [ActionController::class, 'import'])->name('actions.import');
    Route::get('actions/export', [ActionController::class, 'export'])->name('actions.export');
    Route::resource('actions', ActionController::class)->except(['show']);

    Route::resource('zones', ZoneController::class)->except(['show']);

    Route::get('niveau1/export', [Niveau1Controller::class, 'export'])->name('niveau1.export');
    Route::post('niveau1/import', [Niveau1Controller::class, 'import'])->name('niveau1.import');
    Route::resource('niveau1', Niveau1Controller::class)->except(['show']);

    Route::get('niveau2/export', [Niveau2Controller::class, 'export'])->name('niveau2.export');
    Route::post('niveau2/import', [Niveau2Controller::class, 'import'])->name('niveau2.import');
    Route::resource('niveau2', Niveau2Controller::class)->except(['show']);

    Route::get('niveau3/export', [Niveau3Controller::class, 'export'])->name('niveau3.export');
    Route::post('niveau3/import', [Niveau3Controller::class, 'import'])->name('niveau3.import');
    Route::resource('niveau3', Niveau3Controller::class)->except(['show']);

    Route::get('niveau4/export', [Niveau4Controller::class, 'export'])->name('niveau4.export');
    Route::post('niveau4/import', [Niveau4Controller::class, 'import'])->name('niveau4.import');
    Route::resource('niveau4', Niveau4Controller::class)->except(['show']);

    Route::get('localites/export', [LocaliteController::class, 'export'])->name('localites.export');
    Route::post('localites/import', [LocaliteController::class, 'import'])->name('localites.import');
    Route::resource('localites', LocaliteController::class)->except(['show']);

    Route::get('logements/export', [LogementController::class, 'export'])->name('logements.export');
    Route::post('logements/import', [LogementController::class, 'import'])->name('logements.import');
    Route::resource('logements', LogementController::class)->except(['show']);

    Route::get('astreintes/export', [AstreinteController::class, 'export'])->name('astreintes.export');
    Route::post('astreintes/import', [AstreinteController::class, 'import'])->name('astreintes.import');
    Route::resource('astreintes', AstreinteController::class)->except(['show']);

    Route::get('technicites/export', [TechniciteController::class, 'export'])->name('technicites.export');
    Route::post('technicites/import', [TechniciteController::class, 'import'])->name('technicites.import');
    Route::resource('technicites', TechniciteController::class)->except(['show']);

    Route::get('positions-administratives/export', [PositionAdministrativeController::class, 'export'])
        ->name('positions-administratives.export');
    Route::post('positions-administratives/import', [PositionAdministrativeController::class, 'import'])
        ->name('positions-administratives.import');
    Route::resource('positions-administratives', PositionAdministrativeController::class)->except(['show']);

    Route::get('specifiques_harmonises/export', [SpecifiqueHarmoniseController::class, 'export'])
        ->name('specifiques_harmonises.export');
    Route::post('specifiques_harmonises/import', [SpecifiqueHarmoniseController::class, 'import'])
        ->name('specifiques_harmonises.import');
    Route::resource('specifiques_harmonises', SpecifiqueHarmoniseController::class)->except(['show']);
});

Route::middleware(['auth', 'permission:effectifs.access'])->group(function () {
    Route::get('base-definitive', [BaseDefinitiveController::class, 'index'])->name('base-definitive.index');

    Route::get('agents', [AgentController::class, 'index'])->name('agents.index');
    Route::get('agents/create', [AgentController::class, 'create'])->name('agents.create');
    Route::post('agents', [AgentController::class, 'store'])->name('agents.store');
    Route::get('agents/export', [AgentController::class, 'export'])->name('agents.export');
    Route::post('agents/import', [AgentController::class, 'import'])->name('agents.import');
    Route::get('agents/{agent}/edit', [AgentController::class, 'edit'])->name('agents.edit');
    Route::put('agents/{agent}', [AgentController::class, 'update'])->name('agents.update');
    Route::delete('agents/{agent}', [AgentController::class, 'destroy'])->name('agents.destroy');
    Route::post('agents/bulk-delete', [AgentBulkController::class, 'delete'])->name('agents.bulk_delete');

    Route::get('sorties/temporaires', [SortieController::class, 'temporaires'])->name('sorties.temporaires');
    Route::get('sorties/definitives', [SortieController::class, 'definitives'])->name('sorties.definitives');
    Route::get('statistiques/effectifs', [StatistiqueController::class, 'effectifs'])->name('statistiques.effectifs');
});

Route::middleware(['auth', 'permission:budget.access'])->group(function () {
    Route::get('base-salaire', [BaseSalaireController::class, 'index'])->name('base-salaire.index');
    Route::get('tableau-ii', [TableauIIController::class, 'index'])->name('tableau-ii.index');
    Route::get('tableau-ii/export', [TableauIIController::class, 'export'])->name('tableau-ii.export');
    Route::get('statistiques/budget', [StatistiqueController::class, 'budget'])->name('statistiques.budget');
});

Route::middleware('auth')->group(function () {
    Route::get('/ajax/echelles/{categorie}', function ($categorie) {
        return Echelle::where('categorie_id', $categorie)->get();
    })->name('ajax.echelles.by-categorie');

    Route::get('/ajax/classes/{echelle}', function ($echelle) {
        return Classe::where('echelle_id', $echelle)->get();
    })->name('ajax.classes.by-echelle');

    Route::get('/ajax/echelons/{classe}', function ($classe) {
        return Echelon::where('classe_id', $classe)->get();
    })->name('ajax.echelons.by-classe');
});

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    AnneeAcademiqueController,
    FiliereController,
    NiveauController,
    SemestreController,
    MatiereController,
    InscriptionController,
    NoteController,
    BulletinController,
    PaiementController,
    RapportController,
    StageController
};
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Bulletin;

// Route racine redirigeant vers le tableau de bord
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Routes protégées par authentification et vérification
Route::middleware(['auth', 'verified'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes du profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes ressources CRUD (protégées par permissions RBAC)
    Route::resource('annee-academiques', AnneeAcademiqueController::class);
    Route::resource('filieres', FiliereController::class);
    Route::resource('niveaux', NiveauController::class);
    Route::resource('semestres', SemestreController::class);
    Route::post('matieres/export-pdf', [MatiereController::class, 'exportPdf'])->name('matieres.exportPdf');
    Route::resource('matieres', MatiereController::class);

    // Routes pour les utilisateurs
    Route::resource('users', \App\Http\Controllers\UserController::class)->only(['index', 'edit', 'update', 'destroy'])->middleware('role:Admin');

    // Routes pour les inscriptions avec contrôle d'accès
    Route::resource('inscriptions', InscriptionController::class)->middleware('permission:inscriptions.view|inscriptions.manage');

    // Routes pour les paiements avec contrôle d'accès
    Route::get('paiements/export-group-pdf', [PaiementController::class, 'exportGroupPdf'])->name('paiements.exportGroupPdf');
    Route::resource('paiements', PaiementController::class)->middleware('permission:paiements.view|paiements.manage');
    Route::get('paiements/{paiement}/export-pdf', [PaiementController::class, 'exportPdf'])->name('paiements.exportPdf')->middleware('permission:paiements.view|paiements.manage');

    // Routes pour les bulletins avec contrôle d'accès
    Route::resource('bulletins', BulletinController::class)->middleware('permission:notes.view|notes.manage');

    // Routes pour les stages
    Route::resource('stages', controller: StageController::class);
    Route::get('stages/{stage}/lettre-recommandation', [StageController::class, 'lettreRecommandation'])->name('stages.lettre-recommandation');

    // Dashboard individuel pour enseignant connecté
    Route::get('enseignants/dashboard', [\App\Http\Controllers\EnseignantController::class, 'dashboard'])->name('enseignants.dashboard');

    // Cahier de texte et tâches enseignants
    Route::resource('enseignants/cahier', \App\Http\Controllers\CahierDeTexteController::class)->names('enseignants.cahier');
    Route::resource('enseignants/taches', \App\Http\Controllers\TacheController::class)->names('enseignants.taches');

    // Routes pour ressources du cahier de texte (télécharger / supprimer)
    Route::get('enseignants/cahier/{cahier}/ressources/{index}/download', [\App\Http\Controllers\CahierDeTexteController::class, 'downloadResource'])->name('enseignants.cahier.ressource.download');
    Route::delete('enseignants/cahier/{cahier}/ressources/{index}', [\App\Http\Controllers\CahierDeTexteController::class, 'removeResource'])->name('enseignants.cahier.ressource.remove');
    Route::resource('enseignants', \App\Http\Controllers\EnseignantController::class);

    // Module Salles
    Route::resource('salles', \App\Http\Controllers\SalleController::class);

    // Routes pour les notes - CORRECTION COMPLÈTE
    Route::prefix('notes')->name('notes.')->middleware('permission:notes.view|notes.manage')->group(function () {
        // Route principale pour lister les notes
        Route::get('/', [NoteController::class, 'index'])->name('index');

        // Routes CRUD standard
        Route::get('/create', [NoteController::class, 'create'])->name('create');
        Route::post('/', [NoteController::class, 'store'])->name('store');
        Route::post('/bulk', [NoteController::class, 'storeBulk'])->name('store-bulk');
        Route::get('/{note}', [NoteController::class, 'show'])->name('show');
        Route::get('/{note}/edit', [NoteController::class, 'edit'])->name('edit');
        Route::put('/{note}', [NoteController::class, 'update'])->name('update');
        Route::delete('/{note}', [NoteController::class, 'destroy'])->name('destroy');

        // Routes spéciales pour la saisie groupée
        Route::get(
            'inscription/{inscription}/semestre/{semestre}/saisie',
            [NoteController::class, 'saisieGroupee']
        )->name('saisie-groupee');

        Route::post(
            'inscription/{inscription}/semestre/{semestre}/saisie',
            [NoteController::class, 'storeGroupe']
        )->name('store-groupee');

        // Routes pour les bulletins
        Route::get(
            'inscription/{inscription}/semestre/{semestre}/bulletin',
            [NoteController::class, 'bulletin']
        )->name('bulletin');

        Route::get(
            'inscription/{inscription}/semestre/{semestre}/pdf',
            [NoteController::class, 'genererPdf']
        )->name('generer-pdf');
    });

    // Route API pour les matières
    Route::get(
        'api/inscription/{inscription}/semestre/{semestre}/matieres',
        [NoteController::class, 'apiMatieres']
    )->name('api.inscriptions.matieres');

    // Route PDF pour bulletins
    Route::get('bulletins/{bulletin}/pdf', [BulletinController::class, 'pdf'])->name('bulletins.pdf');

    // Routes pour les rapports
    Route::prefix('rapports')->name('rapports.')->middleware('permission:rapports.view|rapports.manage')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::get('/inscriptions', [RapportController::class, 'inscriptions'])->name('inscriptions');
        Route::get('/bulletins', [RapportController::class, 'bulletins'])->name('bulletins');
        // Endpoint JSON pour graphiques (taux de réussite par filière, etc.)
        Route::get('/api/bulletins-stats', [RapportController::class, 'apiBulletins'])->name('bulletins.stats');
        Route::get('/paiements', [RapportController::class, 'paiements'])->name('paiements');
        Route::get('/enseignants', [RapportController::class, 'enseignants'])->name('enseignants');
    });

    // Routes pour les alertes
    Route::prefix('alertes')->name('alertes.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AlerteController::class, 'index'])->name('index');
        Route::post('/{alerte}/marquer-lu', [\App\Http\Controllers\AlerteController::class, 'marquerLu'])->name('marquer-lu');
        Route::post('/marquer-tout-lu', [\App\Http\Controllers\AlerteController::class, 'marquerToutLu'])->name('marquer-tout-lu');
    });

    // Routes pour les emplois du temps
    Route::resource('emplois-du-temps', \App\Http\Controllers\EmploiDuTempsController::class)->except(['show'])->middleware('permission:emplois.view|emplois.manage');
    Route::post('emplois-du-temps/export-pdf', [\App\Http\Controllers\EmploiDuTempsController::class, 'exportPdf'])->name('emplois-du-temps.export-pdf');
    Route::delete('emplois-du-temps/destroy-niveau', [\App\Http\Controllers\EmploiDuTempsController::class, 'destroyNiveau'])->name('emplois-du-temps.destroy-niveau');

    // Routes pour les sauvegardes
    Route::prefix('sauvegardes')->name('sauvegardes.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SauvegardeController::class, 'index'])->name('index');
        Route::post('/creer', [\App\Http\Controllers\SauvegardeController::class, 'creer'])->name('creer');
        Route::get('/telecharger/{filename}', [\App\Http\Controllers\SauvegardeController::class, 'telecharger'])->name('telecharger');
        Route::delete('/supprimer/{filename}', [\App\Http\Controllers\SauvegardeController::class, 'supprimer'])->name('supprimer');
    });

    // Routes pour la gestion des rôles (réservé Admin)
    Route::group(['middleware' => ['role:Admin']], function () {
        Route::resource('roles', \App\Http\Controllers\RoleController::class)->except(['show']);

        // Interface d'administration RBAC
        Route::prefix('admin/rbac')->name('admin.rbac.')->group(function () {
            Route::get('/', [\App\Http\Controllers\RolePermissionController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\RolePermissionController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\RolePermissionController::class, 'store'])->name('store');
            Route::get('/{role}/edit', [\App\Http\Controllers\RolePermissionController::class, 'edit'])->name('edit');
            Route::put('/{role}', [\App\Http\Controllers\RolePermissionController::class, 'update'])->name('update');
            Route::delete('/{role}', [\App\Http\Controllers\RolePermissionController::class, 'destroy'])->name('destroy');
        });
    });
});

require __DIR__ . '/auth.php';

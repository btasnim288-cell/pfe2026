<?php

use App\Http\Controllers\Auth\CandidatAuthController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Candidat\CandidatFormulaireController;
use App\Http\Controllers\Candidat\CandidatureController;
use App\Http\Controllers\Employeur\Auth\EmployeurAuthController;
use App\Http\Controllers\Employeur\Auth\PasswordResetController;
use App\Http\Controllers\Employeur\DashboardController;
use App\Http\Controllers\Employeur\OffreController;
use App\Http\Controllers\Employeur\CandidatController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\MatchingController;
use App\Http\Controllers\Admin\AdminOffreController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');



// CANDIDAT
/*Route::middleware('guest:candidat')->prefix('candidat')->name('candidat.')->group(function () {
    Route::get('/login',                  [CandidatAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',                 [CandidatAuthController::class, 'login']);
    Route::get('/register',               [CandidatAuthController::class, 'showRegister'])->name('register');
    Route::post('/register',              [CandidatAuthController::class, 'register']);
    Route::get('/forgot-password',        [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password',       [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password',        [NewPasswordController::class, 'store'])->name('password.update');
});*/



Route::middleware('guest:candidat')->prefix('candidat')->name('candidat.')->group(function () {
    Route::get('/login',    [CandidatAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [CandidatAuthController::class, 'login']);
    Route::get('/register', [CandidatAuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[CandidatAuthController::class, 'register']);

    // Mot de passe oublié → PasswordResetLinkController existant
    Route::get('/mot-de-passe',      [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password',  [PasswordResetLinkController::class, 'store'])->name('password.email');

    // Reset password → NewPasswordController existant
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password',        [NewPasswordController::class, 'store'])->name('password.update');
});




Route::middleware('auth:candidat')->prefix('candidat')->name('candidat.')->group(function () {
    Route::get('/dashboard',    [CandidatAuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout',      [CandidatAuthController::class, 'logout'])->name('logout');
    Route::get('/formulaire',   [CandidatFormulaireController::class, 'afficherFormulaire'])->name('formulaire');
    Route::post('/formulaire',  [CandidatFormulaireController::class, 'enregistrerFormulaire'])->name('formulaire.enregistrer');
    Route::post('/candidature', [CandidatureController::class, 'store'])->name('candidature.store');
    Route::get('/mes-candidatures', [CandidatureController::class, 'index'])->name('candidatures.index');
    Route::post('/cv/upload',   [CandidatFormulaireController::class, 'uploadCV'])->name('cv.upload');
    Route::delete('/cv/delete', [CandidatFormulaireController::class, 'deleteCV'])->name('cv.delete');
    // ✅ NOUVEAU : Consulter le CV dans le navigateur (sans storage:link)
    Route::get('/cv/voir',        [CandidatFormulaireController::class, 'voirCV'])->name('cv.voir');
    // ✅ NOUVEAU : Télécharger le CV (forcer le download)
    Route::get('/cv/telecharger', [CandidatFormulaireController::class, 'telechargerCV'])->name('cv.telecharger');
    Route::get('/notifications', [\App\Http\Controllers\Candidat\NotificationController::class, 'index'])->name('notifications.index');
});





















// EMPLOYEUR
Route::prefix('employeur')->name('employeur.')->group(function () {
    Route::middleware(['guest:employeur', 'check.guard:employeur'])->group(function () {
        Route::get('login',    [EmployeurAuthController::class, 'showLogin'])->name('login');
        Route::post('login',   [EmployeurAuthController::class, 'login'])->name('login.post');
        Route::get('register', [EmployeurAuthController::class, 'showRegister'])->name('register');
        Route::post('register',[EmployeurAuthController::class, 'register'])->name('register.post');
        Route::get('mot-de-passe-oublie',   [PasswordResetController::class, 'showForgotForm'])->name('password.request');
        Route::post('mot-de-passe-oublie',  [PasswordResetController::class, 'sendResetLink'])->name('password.email');
        Route::get('reinitialiser/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
        Route::post('reinitialiser',        [PasswordResetController::class, 'resetPassword'])->name('password.update');
    });

    Route::middleware('auth:employeur')->group(function () {
        Route::post('logout',   [EmployeurAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::prefix('offres')->name('offres.')->group(function () {
            Route::get('/',              [OffreController::class, 'index'])->name('index');
            Route::get('/creer',         [OffreController::class, 'create'])->name('create');
            Route::post('/store',        [OffreController::class, 'store'])->name('store');
            Route::get('/{id}/modifier', [OffreController::class, 'edit'])->name('edit');
            Route::put('/{id}',          [OffreController::class, 'update'])->name('update');
            Route::delete('/{id}',       [OffreController::class, 'destroy'])->name('destroy');
            Route::patch('/{id}/archiver', [OffreController::class, 'archiver'])->name('archiver');
        });
        Route::get('candidats',                [CandidatController::class, 'index'])->name('candidats.index');
        Route::post('candidats/{id}/accepter', [CandidatController::class, 'accepter'])->name('candidats.accepter');
        Route::post('candidats/{id}/refuser',  [CandidatController::class, 'refuser'])->name('candidats.refuser');
        Route::get('/employeur/candidat/{id}/cv', [CandidatController::class, 'voirCV'])
     ->name('employeur.candidat.cv');
        Route::post('notifications/lire', [\App\Http\Controllers\Employeur\NotificationController::class, 'marquerLu'])->name('notifications.lire');
    });
});

// ADMIN
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['guest:admin', 'check.guard:admin'])->group(function () {
        Route::get('login',  [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout',   [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [MatchingController::class, 'dashboard'])->name('dashboard');
        Route::get('matching',                [MatchingController::class, 'index'])->name('matching.index');
        Route::post('matching/lancer',        [MatchingController::class, 'matcher'])->name('matching.lancer');
        Route::get('matching/resultats/{id}', [MatchingController::class, 'resultats'])->name('matching.resultats');
        Route::post('matching/envoyer',       [MatchingController::class, 'envoyer'])->name('matching.envoyer');
        Route::get('offres/validation',      [AdminOffreController::class, 'index'])->name('offres.validation');
        Route::post('offres/{id}/approuver', [AdminOffreController::class, 'approuver'])->name('offres.approuver');
        Route::post('offres/{id}/rejeter',   [AdminOffreController::class, 'rejeter'])->name('offres.rejeter');
        
          Route::get('/admin/dashboard/decisionnel', function () {
    return view('admin.dashboard_decisionnel');
})->name('admin.dashboard.decisionnel');
    });
   
});

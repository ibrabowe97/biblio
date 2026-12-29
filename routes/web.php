<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\ReadingListController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Portail d'administration & Back-Office (garde "admin" isolé — ADR 0001).
// Chargé avant les routes publiques pour que le mode "subdomain" prenne
// le pas sur les chemins publics homonymes.
require base_path('routes/admin.php');

// Page d'accueil publique (Landing page)
Route::get('/', [LandingController::class, 'index'])->name('home');

// Pages publiques dédiées
Route::get('/fonctionnalites', [PublicPageController::class, 'features'])->name('pages.features');
Route::get('/comment-ca-marche', [PublicPageController::class, 'howItWorks'])->name('pages.how-it-works');
Route::get('/faq', [PublicPageController::class, 'faq'])->name('pages.faq');
Route::get('/charte-licences', [PublicPageController::class, 'licenses'])->name('pages.licenses');

// Catalogue public complet
Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog.index');

// Pages légales
Route::get('/cgu', [LegalController::class, 'cgu'])->name('legal.cgu');
Route::get('/tos', [LegalController::class, 'tos'])->name('legal.tos');

// Authentification par username + password
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store'])->name('login.store');

    Route::get('/inscription', [RegisterController::class, 'create'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store'])->name('register.store');
});

// Espace personnel et actions authentifiées
Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');

    // Publication et gestion de documents
    Route::get('/documents/publier', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/modifier', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Listes personnelles
    Route::get('/liste-de-lecture', [ReadingListController::class, 'index'])->name('reading-list.index');
    Route::post('/documents/{document}/liste-de-lecture', [ReadingListController::class, 'toggle'])->name('reading-list.toggle');

    Route::get('/favoris', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/documents/{document}/favoris', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Historique de lecture & progression PDF.js
    Route::get('/historique', [ReadingHistoryController::class, 'index'])->name('history.index');
    Route::post('/documents/{document}/progression', [ReadingHistoryController::class, 'store'])->name('history.store');

    // Avis & notation
    Route::post('/documents/{document}/avis', [ReviewController::class, 'store'])->name('reviews.store');

    // Mon profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/email', [ProfileController::class, 'updateEmail'])->name('profile.email');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/lire', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Acceptation des CGU / ToS
    Route::post('/conditions/accepter', [LegalController::class, 'acceptTerms'])->name('terms.accept');

    // Vérification de l'adresse e-mail
    Route::get('/email/verifier', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verifier/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Consultation publique d'un document et lecteur PDF sécurisé
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/lire', [DocumentController::class, 'read'])->name('documents.read');
Route::get('/documents/{document}/pdf', [DocumentController::class, 'streamPdf'])
    ->middleware('signed')
    ->name('documents.pdf');

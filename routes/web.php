<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentModerationController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PublisherController;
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

// Espace d'administration (Back-Office)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::post('/clients/{client}/suspendre', [ClientController::class, 'suspend'])->name('clients.suspend');
    Route::post('/clients/{client}/reactiver', [ClientController::class, 'reactivate'])->name('clients.reactivate');
    Route::post('/clients/{client}/archiver', [ClientController::class, 'archive'])->name('clients.archive');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    Route::get('/admins', [AdminUserController::class, 'index'])->name('admins.index');
    Route::get('/admins/creer', [AdminUserController::class, 'create'])->name('admins.create');
    Route::post('/admins', [AdminUserController::class, 'store'])->name('admins.store');
    Route::get('/admins/{admin}/modifier', [AdminUserController::class, 'edit'])->name('admins.edit');
    Route::put('/admins/{admin}', [AdminUserController::class, 'update'])->name('admins.update');
    Route::post('/admins/{admin}/suspendre', [AdminUserController::class, 'suspend'])->name('admins.suspend');
    Route::post('/admins/{admin}/reactiver', [AdminUserController::class, 'reactivate'])->name('admins.reactivate');
    Route::delete('/admins/{admin}', [AdminUserController::class, 'destroy'])->name('admins.destroy');

    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/mot-de-passe', [AccountController::class, 'updatePassword'])->name('account.password');

    Route::get('/domains', [DomainController::class, 'index'])->name('domains.index');
    Route::get('/domains/creer', [DomainController::class, 'create'])->name('domains.create');
    Route::post('/domains', [DomainController::class, 'store'])->name('domains.store');
    Route::get('/domains/{domain}/modifier', [DomainController::class, 'edit'])->name('domains.edit');
    Route::put('/domains/{domain}', [DomainController::class, 'update'])->name('domains.update');
    Route::delete('/domains/{domain}', [DomainController::class, 'destroy'])->name('domains.destroy');

    Route::get('/publishers', [PublisherController::class, 'index'])->name('publishers.index');
    Route::get('/publishers/creer', [PublisherController::class, 'create'])->name('publishers.create');
    Route::post('/publishers', [PublisherController::class, 'store'])->name('publishers.store');
    Route::get('/publishers/{publisher}/modifier', [PublisherController::class, 'edit'])->name('publishers.edit');
    Route::put('/publishers/{publisher}', [PublisherController::class, 'update'])->name('publishers.update');
    Route::delete('/publishers/{publisher}', [PublisherController::class, 'destroy'])->name('publishers.destroy');

    Route::get('/licenses', [LicenseController::class, 'index'])->name('licenses.index');
    Route::get('/licenses/creer', [LicenseController::class, 'create'])->name('licenses.create');
    Route::post('/licenses', [LicenseController::class, 'store'])->name('licenses.store');
    Route::get('/licenses/{license}/modifier', [LicenseController::class, 'edit'])->name('licenses.edit');
    Route::put('/licenses/{license}', [LicenseController::class, 'update'])->name('licenses.update');
    Route::delete('/licenses/{license}', [LicenseController::class, 'destroy'])->name('licenses.destroy');

    Route::get('/documents', [DocumentModerationController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document}', [DocumentModerationController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/modifier', [DocumentModerationController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentModerationController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentModerationController::class, 'destroy'])->name('documents.destroy');
    Route::post('/documents/{document}/approuver', [DocumentModerationController::class, 'approve'])->name('documents.approve');
    Route::post('/documents/{document}/rejeter', [DocumentModerationController::class, 'reject'])->name('documents.reject');
    Route::post('/documents/{document}/demander-modifications', [DocumentModerationController::class, 'requestChanges'])->name('documents.request-changes');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/lire', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/tout-lire', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

// Consultation publique d'un document et lecteur PDF sécurisé
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/lire', [DocumentController::class, 'read'])->name('documents.read');
Route::get('/documents/{document}/pdf', [DocumentController::class, 'streamPdf'])
    ->middleware('signed')
    ->name('documents.pdf');

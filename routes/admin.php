<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentModerationController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\Admin\LicenseController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PortalController;
use App\Http\Controllers\Admin\PublisherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portail d'administration & Back-Office (garde "admin" isolé — ADR 0001)
|--------------------------------------------------------------------------
|
| Ce fichier est chargé avant les routes publiques (routes/web.php) afin
| que le mode "subdomain" prenne le pas sur les chemins publics
| homonymes (ex. /connexion). Le mode "prefix" (défaut) expose le
| Back-Office sous /admin ; le mode "subdomain" le sert à la racine du
| domaine dédié (ex. admin.localhost).
|
*/

$adminDomain = config('admin.routing.domain');
$useSubdomain = config('admin.routing.mode', 'prefix') === 'subdomain'
    && is_string($adminDomain)
    && trim($adminDomain) !== '';

$adminGroup = ['as' => 'admin.'];

if ($useSubdomain) {
    $adminGroup['domain'] = trim($adminDomain);
} else {
    $adminGroup['prefix'] = trim((string) config('admin.routing.prefix', 'admin'), '/');
}

Route::group($adminGroup, function () {
    // Portail d'administration : point d'entrée restreint, sans inscription
    // publique ni réinitialisation autonome.
    Route::middleware('guest:admin')->group(function () {
        Route::get('connexion', [PortalController::class, 'create'])->name('login');
        Route::post('connexion', [PortalController::class, 'store'])->name('login.store');
    });

    // Back-Office : session authentifiée sur le garde "admin".
    Route::middleware(['auth:admin', 'admin'])->group(function () {
        Route::post('deconnexion', [PortalController::class, 'destroy'])->name('logout');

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
});

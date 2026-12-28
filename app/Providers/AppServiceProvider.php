<?php

namespace App\Providers;

use App\Enums\DocumentStatus;
use App\Http\View\Composers\NotificationComposer;
use App\Http\View\Composers\SidebarComposer;
use App\Models\Document;
use App\Models\Domain;
use App\Models\User;
use App\Policies\AdminUserPolicy;
use App\Policies\DocumentPolicy;
use App\Support\SiteBranding;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as IlluminateView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(User::class, AdminUserPolicy::class);

        View::composer('*', function (IlluminateView $view): void {
            $view->with('brand', SiteBranding::current());
        });

        View::composer('layouts.public', function (IlluminateView $view): void {
            if (! $view->offsetExists('footerDomains')) {
                $view->with(
                    'footerDomains',
                    Domain::query()
                        ->active()
                        ->withCount(['documents' => fn ($query) => $query->where('status', DocumentStatus::Approved->value)])
                        ->orderByDesc('documents_count')
                        ->orderBy('name')
                        ->take(3)
                        ->get(),
                );
            }
        });

        View::composer(
            ['layouts.app', 'components.sidebar', 'catalog.index', 'reading-list.index', 'favorites.index'],
            SidebarComposer::class,
        );
        View::composer(['layouts.public', 'layouts.app', 'layouts.admin'], NotificationComposer::class);
    }
}

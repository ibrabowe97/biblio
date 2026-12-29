<?php

namespace App\Providers;

use App\Http\View\Composers\NotificationComposer;
use App\Http\View\Composers\PublicLayoutComposer;
use App\Http\View\Composers\SidebarComposer;
use App\Models\Document;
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
        $this->app->scoped(SiteBranding::class, fn (): SiteBranding => SiteBranding::current());
    }

    public function boot(): void
    {
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(User::class, AdminUserPolicy::class);

        View::composer('*', function (IlluminateView $view): void {
            $view->with('brand', $this->app->make(SiteBranding::class));
        });

        View::composer('layouts.public', PublicLayoutComposer::class);

        View::composer(
            ['layouts.app', 'components.sidebar', 'catalog.index', 'reading-list.index', 'favorites.index'],
            SidebarComposer::class,
        );
        View::composer(['layouts.public', 'layouts.app', 'layouts.admin'], NotificationComposer::class);
    }
}

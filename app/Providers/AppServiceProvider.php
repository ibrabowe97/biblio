<?php

namespace App\Providers;

use App\Http\View\Composers\NotificationComposer;
use App\Http\View\Composers\SidebarComposer;
use App\Models\Document;
use App\Models\User;
use App\Policies\AdminUserPolicy;
use App\Policies\DocumentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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

        View::composer(
            ['layouts.app', 'components.sidebar', 'catalog.index', 'reading-list.index', 'favorites.index'],
            SidebarComposer::class,
        );
        View::composer(['layouts.app', 'layouts.admin'], NotificationComposer::class);
    }
}

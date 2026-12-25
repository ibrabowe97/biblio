<?php

namespace App\Http\View\Composers;

use App\Enums\DocumentStatus;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationComposer
{
    public function compose(View $view): void
    {
        $user = Auth::user();

        $view->with([
            'unreadNotificationsCount' => $user ? $user->unreadNotifications()->count() : 0,
            'recentNotifications' => $user
                ? $user->notifications()->latest()->limit(5)->get()
                : collect(),
            'adminPendingDocumentsCount' => ($user && $user->isAdmin())
                ? Document::query()->where('status', DocumentStatus::Pending->value)->count()
                : 0,
        ]);
    }
}

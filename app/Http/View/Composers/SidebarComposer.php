<?php

namespace App\Http\View\Composers;

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SidebarComposer
{
    public function compose(View $view): void
    {
        $user = Auth::user();

        $readingListIds = $user ? $user->readingList()->visibleTo($user)->pluck('documents.id')->all() : [];
        $favoriteIds = $user ? $user->favorites()->visibleTo($user)->pluck('documents.id')->all() : [];

        $view->with([
            'sidebarCounts' => [
                'catalog' => Document::approved()->count(),
                'reading_list' => count($readingListIds),
                'favorites' => count($favoriteIds),
                'history' => $user
                    ? $user->readingHistories()->whereHas('document', fn ($query) => $query->visibleTo($user))->count()
                    : 0,
            ],
            'userReadingListIds' => $readingListIds,
            'userFavoriteIds' => $favoriteIds,
        ]);
    }
}

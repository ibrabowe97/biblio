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

        $view->with('sidebarCounts', [
            'catalog' => Document::approved()->count(),
            'reading_list' => $user ? $user->readingList()->count() : 0,
            'favorites' => $user ? $user->favorites()->count() : 0,
            'history' => $user ? $user->readingHistories()->count() : 0,
        ]);
    }
}

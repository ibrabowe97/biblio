<?php

namespace App\Http\View\Composers;

use App\Models\Domain;
use Illuminate\View\View;

class PublicLayoutComposer
{
    public function compose(View $view): void
    {
        if ($view->offsetExists('footerDomains')) {
            return;
        }

        $view->with(
            'footerDomains',
            Domain::query()
                ->active()
                ->withApprovedDocumentsCount()
                ->take(3)
                ->get(),
        );
    }
}

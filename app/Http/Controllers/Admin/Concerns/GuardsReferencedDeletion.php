<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

trait GuardsReferencedDeletion
{
    protected function destroyIfUnreferenced(Model $record, string $indexRoute, string $deletedMessage): RedirectResponse
    {
        $documentsCount = $record->documents()->count();

        if ($documentsCount > 0) {
            return redirect()
                ->route($indexRoute)
                ->with('error', "Impossible de supprimer cette entrée car elle est utilisée par {$documentsCount} document(s). Désactivez-la plutôt.");
        }

        $record->delete();

        return redirect()
            ->route($indexRoute)
            ->with('status', $deletedMessage);
    }
}

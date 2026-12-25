<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDomainRequest;
use App\Http\Requests\Admin\UpdateDomainRequest;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DomainController extends Controller
{
    public function index(): View
    {
        $domains = Domain::query()
            ->withCount('documents')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.domains.index', compact('domains'));
    }

    public function create(): View
    {
        return view('admin.domains.create');
    }

    public function store(StoreDomainRequest $request): RedirectResponse
    {
        Domain::query()->create($request->validated());

        return redirect()
            ->route('admin.domains.index')
            ->with('status', 'Domaine créé avec succès.');
    }

    public function edit(Domain $domain): View
    {
        return view('admin.domains.edit', compact('domain'));
    }

    public function update(UpdateDomainRequest $request, Domain $domain): RedirectResponse
    {
        $domain->update($request->validated());

        return redirect()
            ->route('admin.domains.index')
            ->with('status', 'Domaine mis à jour avec succès.');
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        $documentsCount = $domain->documents()->count();

        if ($documentsCount > 0) {
            return redirect()
                ->route('admin.domains.index')
                ->with('error', "Impossible de supprimer cette entrée car elle est utilisée par {$documentsCount} document(s). Désactivez-la plutôt.");
        }

        $domain->delete();

        return redirect()
            ->route('admin.domains.index')
            ->with('status', 'Domaine supprimé avec succès.');
    }
}

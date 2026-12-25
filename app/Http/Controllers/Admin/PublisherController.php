<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublisherType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePublisherRequest;
use App\Http\Requests\Admin\UpdatePublisherRequest;
use App\Models\Publisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function index(): View
    {
        $publishers = Publisher::query()
            ->withCount('documents')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.publishers.index', compact('publishers'));
    }

    public function create(): View
    {
        $types = PublisherType::cases();

        return view('admin.publishers.create', compact('types'));
    }

    public function store(StorePublisherRequest $request): RedirectResponse
    {
        Publisher::query()->create($request->validated());

        return redirect()
            ->route('admin.publishers.index')
            ->with('status', "Maison d'édition créée avec succès.");
    }

    public function edit(Publisher $publisher): View
    {
        $types = PublisherType::cases();

        return view('admin.publishers.edit', compact('publisher', 'types'));
    }

    public function update(UpdatePublisherRequest $request, Publisher $publisher): RedirectResponse
    {
        $publisher->update($request->validated());

        return redirect()
            ->route('admin.publishers.index')
            ->with('status', "Maison d'édition mise à jour avec succès.");
    }

    public function destroy(Publisher $publisher): RedirectResponse
    {
        $documentsCount = $publisher->documents()->count();

        if ($documentsCount > 0) {
            return redirect()
                ->route('admin.publishers.index')
                ->with('error', "Impossible de supprimer cette entrée car elle est utilisée par {$documentsCount} document(s). Désactivez-la plutôt.");
        }

        $publisher->delete();

        return redirect()
            ->route('admin.publishers.index')
            ->with('status', "Maison d'édition supprimée avec succès.");
    }
}

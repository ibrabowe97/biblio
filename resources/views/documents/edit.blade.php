@extends('layouts.app')

@section('title', 'Modifier '.$document->title.' — '.$brand->name())
@section('page_title', 'Modifier le document')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        @if ($document->status === \App\Enums\DocumentStatus::ChangesRequested)
            <div class="mb-6 rounded-xl border border-orange-200 bg-orange-50 p-4 text-orange-900">
                <p class="text-sm font-semibold">Modifications demandées par la modération</p>
                @if (filled($document->moderation_note))
                    <p class="mt-1 text-xs leading-relaxed">{{ $document->moderation_note }}</p>
                @endif
                <p class="mt-2 text-xs text-orange-800">
                    En enregistrant vos modifications, ce document sera automatiquement re-soumis en attente de modération.
                </p>
            </div>
        @endif

        <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Titre</label>
                <input id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="author" class="block text-sm font-medium text-slate-700">Auteur</label>
                    <input id="author" name="author" type="text" value="{{ old('author', $document->author) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <x-smart-select
                    name="domain_id"
                    label="Domaine"
                    :options="$domains"
                    :selected="old('domain_id', $document->domain_id)"
                    placeholder="Rechercher un domaine..."
                    empty-label="Sélectionner un domaine"
                    :allow-empty="false"
                    :required="true"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-smart-select
                    name="publisher_id"
                    label="Maison d’édition / Établissement"
                    :options="$publishers"
                    :selected="old('publisher_id', $document->publisher_id)"
                    placeholder="Rechercher un éditeur..."
                    empty-label="Sélectionner un éditeur"
                    :allow-empty="false"
                    :required="true"
                />
                <x-smart-select
                    name="license_id"
                    label="Licence libre"
                    :options="$licenses->map(fn ($l) => ['id' => $l->id, 'label' => $l->name.' ('.$l->code.')'])"
                    :selected="old('license_id', $document->license_id)"
                    placeholder="Rechercher une licence..."
                    empty-label="Sélectionner une licence"
                    :allow-empty="false"
                    :required="true"
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="published_year" class="block text-sm font-medium text-slate-700">Année de publication</label>
                    <input id="published_year" name="published_year" type="number" value="{{ old('published_year', $document->published_year) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="page_count" class="block text-sm font-medium text-slate-700">Nombre de pages (optionnel)</label>
                    <input id="page_count" name="page_count" type="number" min="1" value="{{ old('page_count', $document->page_count) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $document->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="pdf" class="block text-sm font-medium text-slate-700">Remplacer le PDF (optionnel)</label>
                    <input id="pdf" name="pdf" type="file" accept="application/pdf" class="mt-1 w-full text-sm text-slate-600">
                </div>
                <div>
                    <label for="cover" class="block text-sm font-medium text-slate-700">Remplacer la couverture (optionnelle)</label>
                    <input id="cover" name="cover" type="file" accept="image/*" class="mt-1 w-full text-sm text-slate-600">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    {{ $document->status === \App\Enums\DocumentStatus::ChangesRequested ? 'Enregistrer et re-soumettre à la modération' : 'Enregistrer les modifications' }}
                </button>
                <a href="{{ route('documents.show', $document) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Annuler</a>
            </div>
        </form>
    </div>
@endsection

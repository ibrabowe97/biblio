@extends('layouts.admin')

@section('title', 'Modifier : '.$document->title.' — Administration '.$brand->name())
@section('page_title', 'Modifier le document avant validation')

@section('topbar_actions')
    <a href="{{ route('admin.documents.show', $document) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Retour à la fiche</span>
    </a>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $document->title }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Soumis par {{ $document->user?->name ?? '—' }} · Statut actuel :
                    <span class="font-semibold text-slate-700">{{ $document->status->label() }}</span>
                </p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $document->status->badgeClasses() }}">
                {{ $document->status->label() }}
            </span>
        </div>

        <form id="admin-document-edit-form" method="POST" action="{{ route('admin.documents.update', $document) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Titre <span class="text-rose-500">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="author" class="block text-sm font-medium text-slate-700">Auteur <span class="text-rose-500">*</span></label>
                    <input id="author" name="author" type="text" value="{{ old('author', $document->author) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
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
                    <label for="published_year" class="block text-sm font-medium text-slate-700">Année de publication <span class="text-rose-500">*</span></label>
                    <input id="published_year" name="published_year" type="number" value="{{ old('published_year', $document->published_year) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </div>
                <div>
                    <label for="page_count" class="block text-sm font-medium text-slate-700">Nombre de pages (optionnel)</label>
                    <input id="page_count" name="page_count" type="number" min="1" value="{{ old('page_count', $document->page_count) }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description <span class="text-rose-500">*</span></label>
                <textarea id="description" name="description" rows="5" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">{{ old('description', $document->description) }}</textarea>
            </div>

            <div>
                <label for="cover" class="block text-sm font-medium text-slate-700">Remplacer la couverture (optionnelle, 4 Mo max)</label>
                <input id="cover" name="cover" type="file" accept="image/*" class="mt-1 w-full text-sm text-slate-600">
                @if ($document->cover_url)
                    <p class="mt-1 text-xs text-slate-500">Une couverture est actuellement associée à ce document.</p>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    name="approve_after_save"
                    value="0"
                    class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors"
                >
                    Enregistrer
                </button>

                <x-confirm-modal
                    id="modal-save-and-approve-document"
                    title="Enregistrer et approuver ce document"
                    description="Vos modifications seront enregistrées, le document sera immédiatement publié dans le catalogue public et son auteur sera notifié."
                    form-id="admin-document-edit-form"
                    confirm-name="approve_after_save"
                    confirm-value="1"
                    trigger-label="Enregistrer et approuver"
                    trigger-icon="check-circle-2"
                    trigger-class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors"
                    confirm-label="Enregistrer et publier"
                    tone="success"
                />

                <a href="{{ route('admin.documents.show', $document) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900 ml-auto">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection

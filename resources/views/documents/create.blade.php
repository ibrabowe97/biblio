@extends('layouts.app')

@section('title', 'Publier un document — BiblioHub')
@section('page_title', 'Publier un document')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Titre</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="author" class="block text-sm font-medium text-slate-700">Auteur</label>
                    <input id="author" name="author" type="text" value="{{ old('author') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="domain_id" class="block text-sm font-medium text-slate-700">Domaine</label>
                    <select id="domain_id" name="domain_id" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                        @foreach ($domains as $domain)
                            <option value="{{ $domain->id }}" @selected((int) old('domain_id') === $domain->id)>{{ $domain->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="publisher" class="block text-sm font-medium text-slate-700">Maison d'édition / Établissement</label>
                    <input id="publisher" name="publisher" type="text" value="{{ old('publisher') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="published_year" class="block text-sm font-medium text-slate-700">Année de publication</label>
                    <input id="published_year" name="published_year" type="number" value="{{ old('published_year', date('Y')) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="pdf" class="block text-sm font-medium text-slate-700">Fichier PDF (max 50 Mo)</label>
                    <input id="pdf" name="pdf" type="file" accept="application/pdf" required class="mt-1 w-full text-sm text-slate-600">
                </div>
                <div>
                    <label for="cover" class="block text-sm font-medium text-slate-700">Image de couverture (optionnelle, max 4 Mo)</label>
                    <input id="cover" name="cover" type="file" accept="image/*" class="mt-1 w-full text-sm text-slate-600">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    Publier le document
                </button>
                <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Annuler</a>
            </div>
        </form>
    </div>
@endsection

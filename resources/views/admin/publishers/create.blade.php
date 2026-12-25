@extends('layouts.admin')

@section('title', "Nouvelle maison d'édition — Administration BiblioHub")
@section('page_title', "Nouvelle maison d'édition")

@section('content')
    <div class="max-w-2xl">
        <div class="mb-4">
            <a href="{{ route('admin.publishers.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Retour aux maisons d'édition</span>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.publishers.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom <span class="text-rose-500">*</span></label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('name')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-slate-700 mb-1">Type <span class="text-rose-500">*</span></label>
                <select
                    id="type"
                    name="type"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected(old('type', 'edition') === $type->value)>
                            {{ $type->label() }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-slate-700 mb-1">Slug <span class="text-xs text-slate-400">(généré automatiquement si vide)</span></label>
                <input
                    id="slug"
                    type="text"
                    name="slug"
                    value="{{ old('slug') }}"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-mono focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('slug')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2.5">
                <input type="hidden" name="is_active" value="0">
                <input
                    id="is_active"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', true))
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                >
                <label for="is_active" class="text-sm font-medium text-slate-700">Maison d'édition active</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <a href="{{ route('admin.publishers.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-semibold text-slate-700">
                    Annuler
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                    Créer
                </button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Modération des documents — Administration BiblioHub')
@section('page_title', 'Modération des documents')

@section('content')
    <!-- Badges compteurs par statut -->
    <div class="mb-6 flex flex-wrap items-center gap-2">
        <a
            href="{{ route('admin.documents.index', array_filter(['domain' => $filters['domain'], 'publisher' => $filters['publisher'], 'q' => $filters['q']])) }}"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ empty($filters['status']) ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
        >
            <span>Tous</span>
            <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ empty($filters['status']) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $statusCounts['all'] }}
            </span>
        </a>

        @foreach (\App\Enums\DocumentStatus::cases() as $statusCase)
            @php
                $isActive = ($filters['status'] ?? null) === $statusCase->value;
            @endphp
            <a
                href="{{ route('admin.documents.index', array_filter(['status' => $statusCase->value, 'domain' => $filters['domain'], 'publisher' => $filters['publisher'], 'q' => $filters['q']])) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ $isActive ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
            >
                <span>{{ $statusCase->label() }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $isActive ? 'bg-white/20 text-white' : ($statusCase === \App\Enums\DocumentStatus::Pending && $statusCounts['pending'] > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">
                    {{ $statusCounts[$statusCase->value] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Filtres avancés -->
    <form method="GET" action="{{ route('admin.documents.index') }}" class="mb-6 bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label for="admin-filter-q" class="block text-xs font-semibold text-slate-600 mb-1">Recherche</label>
            <input
                id="admin-filter-q"
                type="text"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Titre, auteur, description..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
            >
        </div>

        <div>
            <label for="admin-filter-status" class="block text-xs font-semibold text-slate-600 mb-1">Statut</label>
            <select
                id="admin-filter-status"
                name="status"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
            >
                <option value="">Tous les statuts</option>
                @foreach (\App\Enums\DocumentStatus::cases() as $statusCase)
                    <option value="{{ $statusCase->value }}" @selected(($filters['status'] ?? '') === $statusCase->value)>
                        {{ $statusCase->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <x-smart-select
            name="domain"
            id="admin-filter-domain"
            label="Domaine"
            :options="$domains"
            :selected="$filters['domain'] ?? null"
            placeholder="Tous les domaines"
            empty-label="Tous les domaines"
        />

        <x-smart-select
            name="publisher"
            id="admin-filter-publisher"
            label="Maison d'édition"
            :options="$publishers"
            :selected="$filters['publisher'] ?? null"
            placeholder="Tous les éditeurs"
            empty-label="Tous les éditeurs"
        />

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                Filtrer
            </button>
            <a href="{{ route('admin.documents.index') }}" class="px-3 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-600">
                Réinitialiser
            </a>
        </div>
    </form>

    <!-- Table des documents -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Document</th>
                        <th class="px-5 py-3.5">Soumis par</th>
                        <th class="px-5 py-3.5">Domaine / Éditeur</th>
                        <th class="px-5 py-3.5">Statut</th>
                        <th class="px-5 py-3.5">Soumis le</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($documents as $document)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $document->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $document->author }} · {{ $document->published_year }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-800">{{ $document->user?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $document->user ? '@'.$document->user->username : '' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-slate-800">{{ $document->domain?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $document->publisher?->name ?? '—' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $document->status->badgeClasses() }}">
                                    {{ $document->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $document->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a
                                    href="{{ route('admin.documents.show', $document) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition-colors"
                                >
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Examiner</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">
                                Aucun document ne correspond aux critères sélectionnés.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($documents->hasPages())
        <div class="mt-6">
            {{ $documents->links() }}
        </div>
    @endif
@endsection

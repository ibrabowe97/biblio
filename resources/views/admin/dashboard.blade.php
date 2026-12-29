@extends('layouts.admin')

@section('title', 'Tableau de bord — Administration '.$brand->name())
@section('page_title', 'Tableau de bord')

@section('content')
    <!-- Indicateurs Documents -->
    <section class="mb-8">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Documents &amp; Modération</h2>
            <a href="{{ route('admin.documents.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                Voir tous les documents →
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <a href="{{ route('admin.documents.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-amber-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">En attente</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i data-lucide="hourglass" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $kpis['documents_pending'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Documents à modérer</p>
            </a>

            <a href="{{ route('admin.documents.index', ['status' => 'approved']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-emerald-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Approuvés</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $kpis['documents_approved'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Visibles dans le catalogue</p>
            </a>

            <a href="{{ route('admin.documents.index', ['status' => 'changes_requested']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-orange-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-orange-700">Modifications demandées</span>
                    <span class="w-9 h-9 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $kpis['documents_changes_requested'] }}</p>
                <p class="mt-1 text-xs text-slate-500">En attente de correction</p>
            </a>

            <a href="{{ route('admin.documents.index', ['status' => 'rejected']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-rose-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-rose-700">Rejetés</span>
                    <span class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-slate-900">{{ $kpis['documents_rejected'] }}</p>
                <p class="mt-1 text-xs text-slate-500">Non publiés</p>
            </a>
        </div>
    </section>

    <!-- Indicateurs Utilisateurs & Activité -->
    <section class="mb-8">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Utilisateurs &amp; Activité</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Clients actifs</span>
                    <i data-lucide="user-check" class="w-4 h-4 text-emerald-600"></i>
                </div>
                <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $kpis['clients_active'] }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-amber-700">Clients suspendus</span>
                    <i data-lucide="user-x" class="w-4 h-4 text-amber-600"></i>
                </div>
                <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $kpis['clients_suspended'] }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-600">Clients archivés</span>
                    <i data-lucide="archive" class="w-4 h-4 text-slate-500"></i>
                </div>
                <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $kpis['clients_archived'] }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-700">Avis publiés</span>
                    <i data-lucide="star" class="w-4 h-4 text-indigo-600"></i>
                </div>
                <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $kpis['reviews_total'] }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-700">Admins actifs</span>
                    <i data-lucide="shield-check" class="w-4 h-4 text-indigo-600"></i>
                </div>
                <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $kpis['admins_active'] }}</p>
            </div>
        </div>
    </section>

    <!-- Derniers documents en attente -->
    <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Derniers documents en attente de modération</h2>
                <p class="text-xs text-slate-500 mt-0.5">Accédez directement à la fiche de modération pour valider ou demander des corrections.</p>
            </div>
            <a
                href="{{ route('admin.documents.index', ['status' => 'pending']) }}"
                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700"
            >
                <span>File complète</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Document</th>
                        <th class="px-5 py-3">Soumis par</th>
                        <th class="px-5 py-3">Domaine / Éditeur</th>
                        <th class="px-5 py-3">Soumis le</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($latestPendingDocuments as $document)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $document->title }}</p>
                                <p class="text-xs text-slate-500">{{ $document->author }} · {{ $document->published_year }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-800">{{ $document->user?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $document->user ? '@'.$document->user->username : '' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-800">{{ $document->domain?->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $document->publisher?->name ?? '—' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">
                                {{ $document->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a
                                    href="{{ route('admin.documents.show', $document) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition-colors"
                                >
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Modérer</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                Aucun document en attente de modération pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

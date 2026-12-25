@extends('layouts.admin')

@section('title', 'Comptes clients — Administration BiblioHub')
@section('page_title', 'Gestion des comptes clients')

@section('content')
    <!-- Badges par statut -->
    <div class="mb-6 flex flex-wrap items-center gap-2">
        <a
            href="{{ route('admin.clients.index', array_filter(['q' => $filters['q']])) }}"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ empty($filters['status']) ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
        >
            <span>Tous</span>
            <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ empty($filters['status']) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $statusCounts['all'] }}
            </span>
        </a>

        @foreach (\App\Enums\UserStatus::cases() as $statusCase)
            @php
                $isActive = ($filters['status'] ?? null) === $statusCase->value;
            @endphp
            <a
                href="{{ route('admin.clients.index', array_filter(['status' => $statusCase->value, 'q' => $filters['q']])) }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold border transition-colors {{ $isActive ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}"
            >
                <span>{{ $statusCase->label() }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $statusCounts[$statusCase->value] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Barre de recherche et filtre -->
    <form method="GET" action="{{ route('admin.clients.index') }}" class="mb-6 bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
        <div class="lg:col-span-2">
            <label for="clients-filter-q" class="block text-xs font-semibold text-slate-600 mb-1">Recherche</label>
            <input
                id="clients-filter-q"
                type="text"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Nom, nom d'utilisateur ou adresse e-mail..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
            >
        </div>

        <div>
            <label for="clients-filter-status" class="block text-xs font-semibold text-slate-600 mb-1">Statut</label>
            <select
                id="clients-filter-status"
                name="status"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
            >
                <option value="">Tous les statuts</option>
                @foreach (\App\Enums\UserStatus::cases() as $statusCase)
                    <option value="{{ $statusCase->value }}" @selected(($filters['status'] ?? '') === $statusCase->value)>
                        {{ $statusCase->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                Filtrer
            </button>
            <a href="{{ route('admin.clients.index') }}" class="px-3 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-600">
                Réinitialiser
            </a>
        </div>
    </form>

    <!-- Liste des clients -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Client</th>
                        <th class="px-5 py-3.5">E-mail</th>
                        <th class="px-5 py-3.5">Activité</th>
                        <th class="px-5 py-3.5">Statut</th>
                        <th class="px-5 py-3.5">Inscrit le</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($clients as $client)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $client->name }}</p>
                                <p class="text-xs text-slate-500">{{ '@'.$client->username }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if ($client->email)
                                    <p class="text-slate-800">{{ $client->email }}</p>
                                    <p class="text-xs {{ $client->hasVerifiedEmail() ? 'text-emerald-600' : 'text-amber-600' }}">
                                        {{ $client->hasVerifiedEmail() ? 'Vérifié' : 'Non vérifié' }}
                                    </p>
                                @else
                                    <span class="text-xs text-slate-400">Non renseigné</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">
                                <p><span class="font-semibold text-slate-900">{{ $client->documents_count }}</span> document(s)</p>
                                <p><span class="font-semibold text-slate-900">{{ $client->reviews_count }}</span> avis</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $client->status->badgeClasses() }}">
                                    {{ $client->status->label() }}
                                </span>
                                @if ($client->status_reason)
                                    <p class="mt-1 text-xs text-slate-500 max-w-xs truncate" title="{{ $client->status_reason }}">
                                        Motif : {{ $client->status_reason }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $client->created_at?->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if (! $client->isSuspended())
                                        <x-confirm-modal
                                            id="suspend-client-{{ $client->id }}"
                                            title="Suspendre {{ $client->name }}"
                                            description="Ce compte client sera suspendu et ne pourra plus se connecter tant qu'il ne sera pas réactivé."
                                            :action="route('admin.clients.suspend', $client)"
                                            method="POST"
                                            trigger-label="Suspendre"
                                            trigger-icon="pause-circle"
                                            trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-semibold transition-colors"
                                            confirm-label="Confirmer la suspension"
                                            tone="warning"
                                            :require-reason="true"
                                            reason-name="reason"
                                            reason-label="Motif de la suspension"
                                            reason-placeholder="Expliquez la raison de la suspension..."
                                        />
                                    @endif

                                    @if (! $client->isActive())
                                        <x-confirm-modal
                                            id="reactivate-client-{{ $client->id }}"
                                            title="Réactiver {{ $client->name }}"
                                            description="Ce compte client redeviendra actif et pourra de nouveau se connecter à BiblioHub."
                                            :action="route('admin.clients.reactivate', $client)"
                                            method="POST"
                                            trigger-label="Réactiver"
                                            trigger-icon="check-circle"
                                            trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold transition-colors"
                                            confirm-label="Réactiver le compte"
                                            tone="primary"
                                        />
                                    @endif

                                    @if (! $client->isArchived())
                                        <x-confirm-modal
                                            id="archive-client-{{ $client->id }}"
                                            title="Archiver {{ $client->name }}"
                                            description="Ce compte client sera archivé et son accès sera bloqué."
                                            :action="route('admin.clients.archive', $client)"
                                            method="POST"
                                            trigger-label="Archiver"
                                            trigger-icon="archive"
                                            trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors"
                                            confirm-label="Archiver le compte"
                                            tone="warning"
                                            :require-reason="true"
                                            reason-name="reason"
                                            reason-label="Motif de l'archivage"
                                            reason-placeholder="Précisez la raison de l'archivage..."
                                        />
                                    @endif

                                    <x-confirm-modal
                                        id="delete-client-{{ $client->id }}"
                                        title="Supprimer définitivement {{ $client->name }}"
                                        description="Cette action supprimera définitivement le compte client ainsi que tous ses documents et fichiers associés."
                                        :action="route('admin.clients.destroy', $client)"
                                        method="DELETE"
                                        trigger-label="Supprimer"
                                        trigger-icon="trash-2"
                                        trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors"
                                        confirm-label="Supprimer définitivement"
                                        tone="danger"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">
                                Aucun compte client ne correspond aux critères sélectionnés.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($clients->hasPages())
        <div class="mt-6">
            {{ $clients->links() }}
        </div>
    @endif
@endsection

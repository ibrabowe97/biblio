@extends('layouts.admin')

@section('title', 'Administrateurs — Administration '.$brand->name())
@section('page_title', 'Gestion des administrateurs')

@section('topbar_actions')
    <a
        href="{{ route('admin.admins.create') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
    >
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span>Nouvel administrateur</span>
    </a>
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">
            Administrateurs actifs : <span class="font-bold text-slate-900">{{ $activeAdminsCount }}</span>
            <span class="text-xs text-slate-400 ml-2">(au moins 1 administrateur actif est requis en permanence)</span>
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Administrateur</th>
                        <th class="px-5 py-3.5">E-mail</th>
                        <th class="px-5 py-3.5">Statut</th>
                        <th class="px-5 py-3.5">Créé le</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($admins as $adminUser)
                        @php
                            $isSelf = auth()->id() === $adminUser->id;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-slate-900">{{ $adminUser->name }}</p>
                                    @if ($isSelf)
                                        <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-semibold uppercase">Vous</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500">{{ '@'.$adminUser->username }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-700">
                                {{ $adminUser->email ?? 'Non renseigné' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $adminUser->status->badgeClasses() }}">
                                    {{ $adminUser->status->label() }}
                                </span>
                                @if ($adminUser->status_reason)
                                    <p class="mt-1 text-xs text-slate-500 max-w-xs truncate" title="{{ $adminUser->status_reason }}">
                                        Motif : {{ $adminUser->status_reason }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $adminUser->created_at?->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @can('update', $adminUser)
                                        <a
                                            href="{{ route('admin.admins.edit', $adminUser) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors"
                                        >
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Modifier</span>
                                        </a>
                                    @endcan

                                    @if (! $adminUser->isSuspended() && auth()->user()->can('suspend', $adminUser))
                                        <x-confirm-modal
                                            id="suspend-admin-{{ $adminUser->id }}"
                                            title="Suspendre {{ $adminUser->name }}"
                                            description="Cet administrateur ne pourra plus accéder au back-office tant qu'il ne sera pas réactivé."
                                            :action="route('admin.admins.suspend', $adminUser)"
                                            method="POST"
                                            trigger-label="Suspendre"
                                            trigger-icon="pause-circle"
                                            trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-semibold transition-colors"
                                            confirm-label="Confirmer la suspension"
                                            tone="warning"
                                            :require-reason="true"
                                            reason-name="reason"
                                            reason-label="Motif de la suspension"
                                            reason-placeholder="Précisez la raison de la suspension..."
                                        />
                                    @endif

                                    @if (! $adminUser->isActive() && auth()->user()->can('update', $adminUser))
                                        <x-confirm-modal
                                            id="reactivate-admin-{{ $adminUser->id }}"
                                            title="Réactiver {{ $adminUser->name }}"
                                            description="Cet administrateur retrouvera l'accès complet au back-office."
                                            :action="route('admin.admins.reactivate', $adminUser)"
                                            method="POST"
                                            trigger-label="Réactiver"
                                            trigger-icon="check-circle"
                                            trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold transition-colors"
                                            confirm-label="Réactiver le compte"
                                            tone="primary"
                                        />
                                    @endif

                                    @can('delete', $adminUser)
                                        <x-confirm-modal
                                            id="delete-admin-{{ $adminUser->id }}"
                                            title="Supprimer {{ $adminUser->name }}"
                                            description="Cette action supprimera définitivement ce compte administrateur."
                                            :action="route('admin.admins.destroy', $adminUser)"
                                            method="DELETE"
                                            trigger-label="Supprimer"
                                            trigger-icon="trash-2"
                                            trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors"
                                            confirm-label="Supprimer définitivement"
                                            tone="danger"
                                        />
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">
                                Aucun administrateur enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($admins->hasPages())
        <div class="mt-6">
            {{ $admins->links() }}
        </div>
    @endif
@endsection

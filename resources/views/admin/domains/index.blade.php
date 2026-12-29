@extends('layouts.admin')

@section('title', 'Domaines — Administration '.$brand->name())
@section('page_title', 'Référentiel des domaines')

@section('topbar_actions')
    <a
        href="{{ route('admin.domains.create') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
    >
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Nouveau domaine</span>
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nom</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Documents</th>
                        <th class="px-5 py-3.5">Statut</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($domains as $domain)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $domain->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-500">{{ $domain->slug }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $domain->documents_count }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $domain->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $domain->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.domains.edit', $domain) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors"
                                    >
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Modifier</span>
                                    </a>

                                    <x-confirm-modal
                                        id="delete-domain-{{ $domain->id }}"
                                        title="Supprimer le domaine « {{ $domain->name }} »"
                                        description="Cette suppression est définitive si aucun document n'est rattaché à ce domaine."
                                        :action="route('admin.domains.destroy', $domain)"
                                        method="DELETE"
                                        trigger-label="Supprimer"
                                        trigger-icon="trash-2"
                                        trigger-class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors"
                                        confirm-label="Supprimer"
                                        tone="danger"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">
                                Aucun domaine enregistré.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($domains->hasPages())
        <div class="mt-6">
            {{ $domains->links() }}
        </div>
    @endif
@endsection

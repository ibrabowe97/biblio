@extends('layouts.admin')

@section('title', "Maisons d'édition — Administration ".$brand->name())
@section('page_title', "Référentiel des maisons d'édition")

@section('topbar_actions')
    <a
        href="{{ route('admin.publishers.create') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
    >
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Nouvel éditeur</span>
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nom</th>
                        <th class="px-5 py-3.5">Type</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Documents</th>
                        <th class="px-5 py-3.5">Statut</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($publishers as $publisher)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $publisher->name }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $publisher->type->label() }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-500">{{ $publisher->slug }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $publisher->documents_count }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $publisher->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $publisher->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.publishers.edit', $publisher) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors"
                                    >
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Modifier</span>
                                    </a>

                                    <x-confirm-modal
                                        id="delete-publisher-{{ $publisher->id }}"
                                        title="Supprimer « {{ $publisher->name }} »"
                                        description="Cette suppression est définitive si aucun document n'est rattaché à cet éditeur."
                                        :action="route('admin.publishers.destroy', $publisher)"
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
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">
                                Aucune maison d'édition enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($publishers->hasPages())
        <div class="mt-6">
            {{ $publishers->links() }}
        </div>
    @endif
@endsection

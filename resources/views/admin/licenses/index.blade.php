@extends('layouts.admin')

@section('title', 'Licences — Administration '.$brand->name())
@section('page_title', 'Référentiel des licences')

@section('topbar_actions')
    <a
        href="{{ route('admin.licenses.create') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors"
    >
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Nouvelle licence</span>
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nom</th>
                        <th class="px-5 py-3.5">Code</th>
                        <th class="px-5 py-3.5">URL</th>
                        <th class="px-5 py-3.5">Documents</th>
                        <th class="px-5 py-3.5">Statut</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($licenses as $license)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $license->name }}</p>
                                @if ($license->description)
                                    <p class="text-xs text-slate-500 mt-0.5 max-w-md truncate">{{ $license->description }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-semibold">{{ $license->code }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                @if ($license->url)
                                    <a href="{{ $license->url }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:underline">
                                        Lien externe ↗
                                    </a>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-700">{{ $license->documents_count }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $license->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $license->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.licenses.edit', $license) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors"
                                    >
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        <span>Modifier</span>
                                    </a>

                                    <x-confirm-modal
                                        id="delete-license-{{ $license->id }}"
                                        title="Supprimer la licence « {{ $license->name }} »"
                                        description="Cette suppression est définitive si aucun document n'utilise cette licence."
                                        :action="route('admin.licenses.destroy', $license)"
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
                                Aucune licence enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($licenses->hasPages())
        <div class="mt-6">
            {{ $licenses->links() }}
        </div>
    @endif
@endsection

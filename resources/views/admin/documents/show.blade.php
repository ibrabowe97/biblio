@extends('layouts.admin')

@section('title', 'Modération : '.$document->title.' — BiblioHub')
@section('page_title', 'Modération du document')

@push('head')
    @vite(['resources/js/pdf-reader.js'])
@endpush

@section('topbar_actions')
    <a href="{{ route('admin.documents.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Liste de modération</span>
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Colonne gauche : Métadonnées & Actions de modération -->
        <div class="xl:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $document->status->badgeClasses() }}">
                            {{ $document->status->label() }}
                        </span>
                        <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $document->title }}</h2>
                        <p class="mt-1 text-sm text-slate-600">Par <span class="font-semibold text-slate-800">{{ $document->author }}</span> ({{ $document->published_year }})</p>
                    </div>
                    @if ($document->cover_url)
                        <img src="{{ $document->cover_url }}" alt="{{ $document->title }}" class="w-16 h-22 rounded-lg object-cover border border-slate-200 shrink-0">
                    @endif
                </div>

                <dl class="mt-5 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <dt class="text-slate-400 font-medium">Soumis par</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">
                            {{ $document->user?->name ?? '—' }}
                            @if ($document->user)
                                <span class="text-slate-500 font-normal">({{ '@'.$document->user->username }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Date de soumission</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $document->created_at?->format('d/m/Y à H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Domaine</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $document->domain?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Maison d'édition</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $document->publisher?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Licence libre</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">
                            {{ $document->license ? $document->license->name.' ('.$document->license->code.')' : '—' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-medium">Pages</dt>
                        <dd class="mt-0.5 font-semibold text-slate-800">{{ $document->page_count ?? 'Non renseigné' }}</dd>
                    </div>
                </dl>

                <div class="mt-5 pt-5 border-t border-slate-100">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Description</h3>
                    <p class="mt-2 text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $document->description }}</p>
                </div>

                @if ($document->moderated_at || filled($document->moderation_note))
                    <div class="mt-5 pt-5 border-t border-slate-100">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Historique de modération</h3>
                        <p class="mt-1.5 text-xs text-slate-600">
                            Dernière décision
                            @if ($document->moderator)
                                par <span class="font-semibold text-slate-800">{{ $document->moderator->name }}</span>
                            @endif
                            @if ($document->moderated_at)
                                le {{ $document->moderated_at->format('d/m/Y à H:i') }}
                            @endif
                        </p>
                        @if (filled($document->moderation_note))
                            <div class="mt-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                                <span class="font-semibold">Note :</span> {{ $document->moderation_note }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Panneau des 4 actions de modération + Suppression -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900">Décision de modération</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- 1. Approuver -->
                    @if ($document->status->canTransitionTo(\App\Enums\DocumentStatus::Approved))
                        <x-confirm-modal
                            id="modal-approve-document"
                            title="Approuver ce document"
                            description="Le document sera immédiatement publié dans le catalogue public et son auteur recevra une notification."
                            :action="route('admin.documents.approve', $document)"
                            method="POST"
                            trigger-label="Approuver"
                            trigger-icon="check-circle-2"
                            trigger-class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors"
                            confirm-label="Confirmer l'approbation"
                            tone="success"
                            class="w-full block"
                        />
                    @else
                        <div class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-semibold">
                            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            <span>Déjà approuvé</span>
                        </div>
                    @endif

                    <!-- 4. Modifier puis valider -->
                    <a
                        href="{{ route('admin.documents.edit', $document) }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors"
                    >
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                        <span>Modifier puis valider</span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-100">
                    <!-- 3. Demander des changements -->
                    @if ($document->status->canTransitionTo(\App\Enums\DocumentStatus::ChangesRequested))
                        <x-confirm-modal
                            id="modal-request-changes"
                            title="Demander des changements"
                            description="Indiquez clairement à l'auteur les corrections attendues avant une nouvelle soumission."
                            :action="route('admin.documents.request-changes', $document)"
                            method="POST"
                            trigger-label="Demander des changements"
                            trigger-icon="message-square-warning"
                            trigger-class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 text-sm font-semibold transition-colors"
                            confirm-label="Envoyer la demande"
                            tone="warning"
                            :require-reason="true"
                            reason-name="moderation_note"
                            reason-label="Modifications demandées"
                            reason-placeholder="Ex. : Merci de préciser l'éditeur exact et d'enrichir le résumé..."
                        />
                    @endif

                    <!-- 2. Rejeter -->
                    @if ($document->status->canTransitionTo(\App\Enums\DocumentStatus::Rejected))
                        <x-confirm-modal
                            id="modal-reject-document"
                            title="Rejeter ce document"
                            description="Le document ne sera pas publié dans le catalogue public. L'auteur sera notifié avec votre motif."
                            :action="route('admin.documents.reject', $document)"
                            method="POST"
                            trigger-label="Rejeter"
                            trigger-icon="x-circle"
                            trigger-class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-sm font-semibold transition-colors"
                            confirm-label="Confirmer le rejet"
                            tone="danger"
                            :require-reason="true"
                            reason-name="moderation_note"
                            reason-label="Motif du rejet"
                            reason-placeholder="Ex. : Contenu protégé par droit d'auteur non compatible avec la licence sélectionnée..."
                        />
                    @endif

                    <!-- Supprimer définitivement -->
                    <x-confirm-modal
                        id="modal-delete-document"
                        title="Supprimer définitivement le document"
                        description="Cette action supprimera le document ainsi que ses fichiers PDF et couverture associés de manière irréversible."
                        :action="route('admin.documents.destroy', $document)"
                        method="DELETE"
                        trigger-label="Supprimer"
                        trigger-icon="trash-2"
                        trigger-class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-slate-600 text-sm font-semibold transition-colors"
                        confirm-label="Supprimer définitivement"
                        tone="danger"
                    />
                </div>
            </div>
        </div>

        <!-- Colonne droite : Aperçu PDF.js embarqué -->
        <div class="xl:col-span-7">
            <div
                id="pdf-reader-root"
                data-pdf-url="{{ $pdfUrl }}"
                data-progress-url=""
                data-initial-page="1"
                data-theme="light"
                class="bg-white rounded-2xl border border-slate-200 overflow-hidden"
            >
                <div class="px-4 py-3 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <button type="button" id="pdf-prev" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100">
                            Précédent
                        </button>
                        <span class="text-xs text-slate-600">
                            Page
                            <input
                                id="pdf-page-input"
                                type="number"
                                min="1"
                                value="1"
                                aria-label="Numéro de page"
                                class="w-14 mx-1 rounded-lg border border-slate-300 bg-white px-2 py-1 text-center text-xs"
                            >
                            / <span id="pdf-page-count">-</span>
                        </span>
                        <button type="button" id="pdf-next" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100">
                            Suivant
                        </button>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" id="pdf-zoom-out" aria-label="Zoom arrière" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100">-</button>
                        <span id="pdf-zoom-label" class="text-xs font-semibold text-slate-600 w-11 text-center">120%</span>
                        <button type="button" id="pdf-zoom-in" aria-label="Zoom avant" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100">+</button>
                        <button type="button" id="pdf-fullscreen" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100">
                            Plein écran
                        </button>
                    </div>
                </div>

                <div id="pdf-stage" class="reader-light p-5 flex flex-col items-center justify-center overflow-auto min-h-[65vh]">
                    <p id="pdf-status" class="text-sm text-slate-500 mb-3">Chargement de l'aperçu PDF…</p>
                    <canvas id="pdf-canvas" class="shadow-md bg-white max-w-full"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

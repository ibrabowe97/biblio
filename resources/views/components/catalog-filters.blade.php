@props([
    'action',
    'filters' => [],
    'selectedFilters' => [],
    'domains' => collect(),
    'publishers' => collect(),
    'licenses' => collect(),
    'years' => collect(),
])

<form method="GET" action="{{ $action }}" class="px-4 sm:px-6 lg:px-8 py-3.5 space-y-2.5">
    <!-- Ligne 1 : Barre de recherche + Bouton Filtrer + Bouton Réinitialiser -->
    <div class="flex items-center gap-2.5">
        <div class="relative flex-1">
            <i data-lucide="search" stroke-width="1.6" class="w-4 h-4 text-muted/70 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Rechercher un titre, un auteur, un domaine ou un établissement…"
                class="w-full pl-10 pr-4 py-2 text-[13.5px] bg-paper border border-hairline rounded-lg text-ink placeholder:text-muted/60 focus:bg-white focus:outline-none focus:border-editorial/50 focus:ring-4 focus:ring-editorial/5 transition-all"
            >
        </div>

        <button
            type="submit"
            class="inline-flex items-center gap-1.5 px-4 py-2 text-[13px] font-medium text-white bg-editorial hover:bg-editorial-hover rounded-lg transition-colors whitespace-nowrap shrink-0"
        >
            <i data-lucide="search" stroke-width="1.6" class="w-3.5 h-3.5"></i>
            <span>Filtrer</span>
        </button>

        <a
            href="{{ $action }}"
            class="inline-flex items-center gap-1.5 px-3 py-2 text-[13px] font-medium text-muted hover:text-ink bg-white hover:bg-paper border border-hairline hover:border-ink/25 rounded-lg transition-colors whitespace-nowrap shrink-0"
        >
            <i data-lucide="rotate-ccw" stroke-width="1.6" class="w-3.5 h-3.5"></i>
            <span class="hidden sm:inline">Réinitialiser</span>
        </a>
    </div>

    <!-- Ligne 2 : Filtres rapides multi-critères -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-start">
        <div class="hidden lg:flex lg:col-span-1 items-center gap-1.5 text-[12px] font-medium text-muted py-2">
            <i data-lucide="sliders-horizontal" stroke-width="1.6" class="w-3.5 h-3.5 shrink-0"></i>
            <span>Filtres</span>
        </div>

        <div class="lg:col-span-3">
            <x-smart-select
                name="domain"
                id="filter-domain"
                theme="editorial"
                :options="$domains"
                :selected="$selectedFilters['domain'] ?? null"
                placeholder="Tous les domaines"
                empty-label="Tous les domaines"
            />
        </div>

        <div class="lg:col-span-3">
            <x-smart-select
                name="publisher"
                id="filter-publisher"
                theme="editorial"
                :options="$publishers"
                :selected="$selectedFilters['publisher'] ?? null"
                placeholder="Toutes les maisons / étab."
                empty-label="Toutes les maisons / étab."
            />
        </div>

        <div class="lg:col-span-3">
            <x-smart-select
                name="license"
                id="filter-license"
                theme="editorial"
                :options="$licenses->map(fn ($l) => ['id' => $l->id, 'label' => $l->name.' ('.$l->code.')'])"
                :selected="$selectedFilters['license'] ?? null"
                placeholder="Toutes les licences"
                empty-label="Toutes les licences"
            />
        </div>

        <div class="lg:col-span-2">
            <x-smart-select
                name="year"
                id="filter-year"
                theme="editorial"
                :options="$years->map(fn ($y) => ['id' => $y, 'label' => (string) $y])"
                :selected="$selectedFilters['year'] ?? null"
                placeholder="Toutes années"
                empty-label="Toutes années"
            />
        </div>
    </div>
</form>

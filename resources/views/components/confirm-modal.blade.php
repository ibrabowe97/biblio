@props([
    'id' => null,
    'title' => 'Confirmer cette action',
    'description' => 'Êtes-vous sûr de vouloir continuer ?',
    'action' => null,
    'method' => 'POST',
    'formId' => null,
    'confirmName' => null,
    'confirmValue' => null,
    'triggerLabel' => 'Confirmer',
    'triggerIcon' => null,
    'triggerClass' => 'inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition-colors',
    'confirmLabel' => 'Confirmer',
    'cancelLabel' => 'Annuler',
    'tone' => 'danger',
    'requireReason' => false,
    'reasonName' => 'moderation_note',
    'reasonLabel' => 'Motif obligatoire',
    'reasonPlaceholder' => 'Précisez le motif de cette décision...',
    'errorBag' => null,
])

@php
    $modalId = $id ?: 'confirm-modal-'.\Illuminate\Support\Str::random(6);
    $httpMethod = strtoupper($method);

    $confirmButtonClasses = match ($tone) {
        'success' => 'bg-emerald-600 hover:bg-emerald-700 text-white',
        'warning' => 'bg-amber-600 hover:bg-amber-700 text-white',
        'primary' => 'bg-indigo-600 hover:bg-indigo-700 text-white',
        default => 'bg-rose-600 hover:bg-rose-700 text-white',
    };

    $iconContainerClasses = match ($tone) {
        'success' => 'bg-emerald-100 text-emerald-700',
        'warning' => 'bg-amber-100 text-amber-700',
        'primary' => 'bg-indigo-100 text-indigo-700',
        default => 'bg-rose-100 text-rose-700',
    };

    $iconName = match ($tone) {
        'success' => 'check-circle-2',
        'primary' => 'help-circle',
        default => 'alert-triangle',
    };

    $bag = $errorBag && isset($errors) ? $errors->getBag($errorBag) : ($errors ?? null);
    $shouldAutoOpen = $requireReason && $bag && $bag->has($reasonName) && old('_modal_id') === $modalId;
@endphp

<div
    x-data="{ open: @js($shouldAutoOpen), openModal() { this.open = true; this.$nextTick(() => window.refreshIcons && window.refreshIcons()); } }"
    @keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => 'inline-block']) }}
    data-confirm-modal="{{ $modalId }}"
>
    @if (isset($trigger))
        <div @click="openModal()">
            {{ $trigger }}
        </div>
    @else
        <button
            type="button"
            @click="openModal()"
            class="{{ $triggerClass }}"
        >
            @if ($triggerIcon)
                <i data-lucide="{{ $triggerIcon }}" class="w-4 h-4"></i>
            @endif
            <span>{{ $triggerLabel }}</span>
        </button>
    @endif

    <template x-teleport="body">
        <div
            x-show="open"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $modalId }}-title"
            style="display: none;"
        >
            <div
                @click.outside="open = false"
                class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden text-left"
            >
                <div class="p-6">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $iconContainerClasses }}">
                            <i data-lucide="{{ $iconName }}" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 id="{{ $modalId }}-title" class="text-base font-bold text-slate-900">
                                {{ $title }}
                            </h3>
                            <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                                {{ $description }}
                            </p>
                        </div>
                    </div>

                    @if ($formId)
                        <div class="mt-5 space-y-4">
                            {{ $slot }}

                            <div class="flex items-center justify-end gap-2.5 pt-2">
                                <button
                                    type="button"
                                    @click="open = false"
                                    class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 transition-colors"
                                >
                                    {{ $cancelLabel }}
                                </button>
                                <button
                                    type="submit"
                                    form="{{ $formId }}"
                                    @if ($confirmName) name="{{ $confirmName }}" @endif
                                    @if ($confirmValue !== null) value="{{ $confirmValue }}" @endif
                                    @click="open = false"
                                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors {{ $confirmButtonClasses }}"
                                >
                                    {{ $confirmLabel }}
                                </button>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ $action }}" class="mt-5 space-y-4">
                            @csrf
                            @if (! in_array($httpMethod, ['GET', 'POST'], true))
                                @method($httpMethod)
                            @endif
                            <input type="hidden" name="_modal_id" value="{{ $modalId }}">

                            @if ($requireReason)
                                <div>
                                    <label for="{{ $modalId }}-reason" class="block text-sm font-medium text-slate-700 mb-1">
                                        {{ $reasonLabel }} <span class="text-rose-500" aria-hidden="true">*</span>
                                    </label>
                                    <textarea
                                        id="{{ $modalId }}-reason"
                                        name="{{ $reasonName }}"
                                        rows="4"
                                        required
                                        placeholder="{{ $reasonPlaceholder }}"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                                    >{{ old('_modal_id') === $modalId ? old($reasonName) : '' }}</textarea>
                                    @if ($bag && $bag->has($reasonName) && old('_modal_id') === $modalId)
                                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $bag->first($reasonName) }}</p>
                                    @endif
                                </div>
                            @endif

                            {{ $slot }}

                            <div class="flex items-center justify-end gap-2.5 pt-2">
                                <button
                                    type="button"
                                    @click="open = false"
                                    class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 transition-colors"
                                >
                                    {{ $cancelLabel }}
                                </button>
                                <button
                                    type="submit"
                                    class="px-4 py-2 rounded-xl text-sm font-semibold transition-colors {{ $confirmButtonClasses }}"
                                >
                                    {{ $confirmLabel }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </template>
</div>

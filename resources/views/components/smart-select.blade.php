@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Sélectionner...',
    'required' => false,
    'allowEmpty' => true,
    'emptyLabel' => 'Toutes les options',
    'id' => null,
    'errorKey' => null,
    'theme' => 'default',
])

@php
    $componentId = $id ?: preg_replace('/[^a-zA-Z0-9_-]+/', '-', $name);
    $resolvedErrorKey = $errorKey ?: $name;
    $resolvedSelected = old($resolvedErrorKey, $selected);
    if ($resolvedSelected instanceof \BackedEnum) {
        $resolvedSelected = $resolvedSelected->value;
    }
    $resolvedSelectedString = $resolvedSelected === null ? '' : (string) $resolvedSelected;
    $invalidMessage = 'Aucune correspondance trouvée : veuillez sélectionner une valeur dans la liste.';

    $normalizedOptions = collect($options)->map(function ($option): array {
        if (is_array($option)) {
            $optId = $option['id'] ?? $option['value'] ?? '';
            $optLabel = $option['label'] ?? $option['name'] ?? (string) $optId;

            return [
                'id' => (string) $optId,
                'label' => (string) $optLabel,
            ];
        }

        if ($option instanceof \BackedEnum) {
            $optId = (string) $option->value;
            $optLabel = method_exists($option, 'label') ? (string) $option->label() : $optId;

            return [
                'id' => $optId,
                'label' => $optLabel,
            ];
        }

        if (is_object($option)) {
            $optId = $option->id ?? '';
            $optLabel = $option->label ?? $option->name ?? (string) $optId;

            return [
                'id' => (string) $optId,
                'label' => (string) $optLabel,
            ];
        }

        return [
            'id' => (string) $option,
            'label' => (string) $option,
        ];
    })->values()->all();

    $isAutocomplete = count($normalizedOptions) > 10;
    $styles = $theme === 'editorial'
        ? [
            'select' => 'w-full rounded-lg border border-hairline bg-paper px-3 py-2 text-[13.5px] text-ink focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5 transition-all',
            'input' => 'w-full rounded-lg border border-hairline bg-paper pl-3 pr-8 py-2 text-[13.5px] text-ink placeholder:text-muted/60 focus:bg-white focus:border-editorial/50 focus:outline-none focus:ring-4 focus:ring-editorial/5 transition-all',
            'listbox' => 'rounded-xl border-hairline',
            'emptyBase' => 'text-muted hover:bg-paper',
            'emptySelected' => 'font-medium text-editorial bg-editorial/5',
            'optionSelected' => 'font-medium text-editorial bg-editorial/5',
            'optionUnselected' => 'text-ink',
            'optionHighlight' => 'bg-paper text-ink',
            'optionIdle' => 'text-muted hover:bg-paper hover:text-ink',
        ]
        : [
            'select' => 'w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100',
            'input' => 'w-full rounded-xl border border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100',
            'listbox' => 'rounded-xl border-slate-200',
            'emptyBase' => 'text-slate-500 hover:bg-slate-50',
            'emptySelected' => 'font-semibold text-indigo-700 bg-indigo-50/60',
            'optionSelected' => 'font-semibold text-indigo-700 bg-indigo-50',
            'optionUnselected' => 'text-slate-700',
            'optionHighlight' => 'bg-indigo-50/80 text-indigo-900',
            'optionIdle' => 'text-slate-700 hover:bg-slate-50',
        ];

    $alpineConfig = [
        'options' => $normalizedOptions,
        'selectedId' => $resolvedSelectedString,
        'allowEmpty' => (bool) $allowEmpty,
        'emptyLabel' => $emptyLabel,
        'invalidMessage' => $invalidMessage,
    ];
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if ($label)
        <label for="{{ $componentId }}" class="block text-sm font-medium text-slate-700 mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-rose-500" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if (! $isAutocomplete)
        <select
            id="{{ $componentId }}"
            name="{{ $name }}"
            data-smart-select="native"
            @if ($required) required @endif
            class="{{ $styles['select'] }}"
        >
            @if ($allowEmpty)
                <option value="">{{ $emptyLabel }}</option>
            @endif
            @foreach ($normalizedOptions as $option)
                <option value="{{ $option['id'] }}" @selected($resolvedSelectedString === $option['id'])>
                    {{ $option['label'] }}
                </option>
            @endforeach
        </select>
    @else
        <div
            x-data="smartSelect(@js($alpineConfig))"
            data-smart-select="autocomplete"
            data-invalid-message="{{ $invalidMessage }}"
            class="relative"
        >
            <input type="hidden" name="{{ $name }}" :value="selectedId">

            <div class="relative">
                <input
                    id="{{ $componentId }}"
                    type="text"
                    x-model="query"
                    @focus="onFocus()"
                    @input="onInput()"
                    @keydown="onKeydown($event)"
                    @blur="validateOnLeave()"
                    placeholder="{{ $placeholder }}"
                    autocomplete="off"
                    role="combobox"
                    :aria-expanded="open ? 'true' : 'false'"
                    aria-autocomplete="list"
                    aria-controls="{{ $componentId }}-listbox"
                    @if ($required) required @endif
                    class="{{ $styles['input'] }}"
                    :class="invalidError ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : ''"
                >

                <button
                    type="button"
                    x-show="allowEmpty && (selectedId !== '' || query !== '')"
                    @mousedown.prevent="clearSelection()"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1"
                    aria-label="Effacer la sélection"
                    style="display: none;"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div
                id="{{ $componentId }}-listbox"
                role="listbox"
                x-show="open"
                x-transition.opacity
                class="absolute z-30 mt-1 w-full max-h-60 overflow-auto border bg-white py-1 shadow-lg text-sm {{ $styles['listbox'] }}"
                style="display: none;"
            >
                @if ($allowEmpty)
                    <button
                        type="button"
                        role="option"
                        @mousedown.prevent="clearSelection()"
                        class="w-full text-left px-3.5 py-2 {{ $styles['emptyBase'] }}"
                        :class="selectedId === '' ? '{{ $styles['emptySelected'] }}' : ''"
                    >
                        {{ $emptyLabel }}
                    </button>
                @endif

                <template x-for="(option, index) in filteredOptions" :key="option.id">
                    <button
                        type="button"
                        role="option"
                        @mousedown.prevent="select(option)"
                        @mouseenter="highlightedIndex = index"
                        class="w-full text-left px-3.5 py-2 transition-colors"
                        :class="[
                            String(option.id) === String(selectedId) ? '{{ $styles['optionSelected'] }}' : '{{ $styles['optionUnselected'] }}',
                            highlightedIndex === index ? '{{ $styles['optionHighlight'] }}' : '{{ $styles['optionIdle'] }}',
                        ]"
                        x-text="option.label"
                    ></button>
                </template>

                <div
                    x-show="filteredOptions.length === 0"
                    class="px-3.5 py-2 text-xs text-slate-500"
                    style="display: none;"
                >
                    {{ $invalidMessage }}
                </div>
            </div>

            <p
                x-show="invalidError !== ''"
                x-text="invalidError"
                class="mt-1 text-xs font-medium text-rose-600"
                role="alert"
                style="display: none;"
            ></p>
        </div>
    @endif

    @if (isset($errors) && $errors->has($resolvedErrorKey))
        <p class="mt-1 text-xs font-medium text-rose-600">{{ $errors->first($resolvedErrorKey) }}</p>
    @endif
</div>

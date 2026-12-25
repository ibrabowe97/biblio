@php
    $flashItems = [
        [
            'message' => session('status'),
            'role' => 'status',
            'icon' => 'check-circle-2',
            'wrapper' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
            'iconColor' => 'text-emerald-600',
            'closeColor' => 'text-emerald-600 hover:bg-emerald-100',
        ],
        [
            'message' => session('info'),
            'role' => 'status',
            'icon' => 'info',
            'wrapper' => 'bg-indigo-50 border-indigo-200 text-indigo-900',
            'iconColor' => 'text-indigo-600',
            'closeColor' => 'text-indigo-600 hover:bg-indigo-100',
        ],
        [
            'message' => session('warning'),
            'role' => 'alert',
            'icon' => 'alert-triangle',
            'wrapper' => 'bg-amber-50 border-amber-200 text-amber-900',
            'iconColor' => 'text-amber-600',
            'closeColor' => 'text-amber-700 hover:bg-amber-100',
        ],
        [
            'message' => session('error'),
            'role' => 'alert',
            'icon' => 'alert-circle',
            'wrapper' => 'bg-rose-50 border-rose-200 text-rose-900',
            'iconColor' => 'text-rose-600',
            'closeColor' => 'text-rose-600 hover:bg-rose-100',
        ],
    ];
@endphp

@foreach ($flashItems as $flash)
    @if (filled($flash['message']))
        <div
            x-data="{ visible: true }"
            x-show="visible"
            x-transition.opacity.duration.200ms
            role="{{ $flash['role'] }}"
            class="mb-4 px-4 py-3 rounded-xl border text-sm font-medium flex items-start justify-between gap-3 shadow-xs {{ $flash['wrapper'] }}"
        >
            <div class="flex items-start gap-2.5 min-w-0">
                <i data-lucide="{{ $flash['icon'] }}" class="w-4 h-4 shrink-0 mt-0.5 {{ $flash['iconColor'] }}"></i>
                <span class="leading-snug">{{ $flash['message'] }}</span>
            </div>
            <button
                type="button"
                @click="visible = false"
                aria-label="Fermer la notification"
                class="p-1 -m-1 rounded-lg transition-colors shrink-0 {{ $flash['closeColor'] }}"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div
        x-data="{ visible: true }"
        x-show="visible"
        x-transition.opacity.duration.200ms
        role="alert"
        class="mb-6 px-4 py-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm shadow-xs"
    >
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-2.5 min-w-0">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5 text-rose-600"></i>
                <div>
                    <p class="font-semibold text-rose-900">Veuillez corriger les erreurs suivantes :</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5 text-rose-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button
                type="button"
                @click="visible = false"
                aria-label="Fermer la notification"
                class="p-1 -m-1 rounded-lg text-rose-600 hover:bg-rose-100 transition-colors shrink-0"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
@endif

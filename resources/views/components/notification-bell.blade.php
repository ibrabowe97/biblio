@props([
    'unreadCount' => 0,
    'notifications' => collect(),
    'admin' => false,
])

@php
    $indexRoute = $admin ? 'admin.notifications.index' : 'notifications.index';
    $readRoute = $admin ? 'admin.notifications.read' : 'notifications.read';
    $readAllRoute = $admin ? 'admin.notifications.read-all' : 'notifications.read-all';
    $displayCount = $unreadCount > 99 ? '99+' : (string) $unreadCount;
    $bellButtonClass = $admin
        ? 'relative p-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors'
        : 'relative p-2 rounded-lg border border-hairline bg-white text-muted hover:border-ink/30 hover:text-ink transition-colors';
    $dropdownBorder = $admin ? 'rounded-2xl border-slate-200' : 'rounded-xl border-hairline';
    $accentText = $admin ? 'text-indigo-600 hover:text-indigo-800' : 'text-editorial hover:text-editorial-hover';
    $unreadBg = $admin ? 'bg-indigo-50/40' : 'bg-editorial/5';
    $pillClass = $admin ? 'bg-indigo-100 text-indigo-700' : 'bg-editorial/10 text-editorial';
@endphp

<div
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="relative"
    data-notification-bell
>
    <button
        type="button"
        @click="open = !open"
        aria-label="Notifications"
        :aria-expanded="open ? 'true' : 'false'"
        class="{{ $bellButtonClass }}"
    >
        <i data-lucide="bell" stroke-width="1.6" class="w-4 h-4"></i>

        @if ($unreadCount > 0)
            <span
                data-unread-badge
                class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center leading-none shadow-xs"
            >
                {{ $displayCount }}
            </span>
        @endif
    </button>

    <div
        x-show="open"
        x-transition.opacity
        @click.outside="open = false"
        class="absolute right-0 mt-2 w-80 sm:w-96 border bg-white shadow-xl z-40 overflow-hidden {{ $dropdownBorder }}"
        style="display: none;"
    >
        <div class="px-4 py-3 border-b {{ $admin ? 'border-slate-100 bg-slate-50/70' : 'border-hairline bg-paper' }} flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold {{ $admin ? 'text-slate-900' : 'text-ink' }}">Notifications</span>
                @if ($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $pillClass }}">
                        {{ $unreadCount }} non {{ $unreadCount > 1 ? 'lues' : 'lue' }}
                    </span>
                @endif
            </div>

            @if ($unreadCount > 0 && Route::has($readAllRoute))
                <form method="POST" action="{{ route($readAllRoute) }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium {{ $accentText }}">
                        Tout lire
                    </button>
                </form>
            @endif
        </div>

        <div class="divide-y {{ $admin ? 'divide-slate-100' : 'divide-hairline' }} max-h-80 overflow-y-auto">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="px-4 py-3 {{ $isUnread ? $unreadBg : 'bg-white' }} {{ $admin ? 'hover:bg-slate-50' : 'hover:bg-paper' }} transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            @if (! empty($data['url']))
                                <a href="{{ $data['url'] }}" class="text-xs font-medium {{ $admin ? 'text-slate-900 hover:text-indigo-700' : 'text-ink hover:text-editorial' }} block truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </a>
                            @else
                                <p class="text-xs font-medium {{ $admin ? 'text-slate-900' : 'text-ink' }} truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </p>
                            @endif
                            @if (! empty($data['message']))
                                <p class="mt-0.5 text-xs {{ $admin ? 'text-slate-600' : 'text-muted' }} line-clamp-2">{{ $data['message'] }}</p>
                            @endif
                            <p class="mt-1 text-[11px] {{ $admin ? 'text-slate-400' : 'text-muted/70' }}">
                                {{ $notification->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        @if ($isUnread && Route::has($readRoute))
                            <form method="POST" action="{{ route($readRoute, $notification->id) }}" class="shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    title="Marquer comme lue"
                                    class="p-1 rounded-lg transition-colors {{ $admin ? 'text-indigo-600 hover:bg-indigo-100' : 'text-editorial hover:bg-editorial/10' }}"
                                >
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-xs {{ $admin ? 'text-slate-500' : 'text-muted' }}">
                    Aucune notification pour le moment.
                </div>
            @endforelse
        </div>

        @if (Route::has($indexRoute))
            <div class="px-4 py-2.5 border-t {{ $admin ? 'border-slate-100 bg-slate-50/70' : 'border-hairline bg-paper' }} text-center">
                <a href="{{ route($indexRoute) }}" class="text-xs font-medium {{ $accentText }}">
                    Voir toutes les notifications →
                </a>
            </div>
        @endif
    </div>
</div>

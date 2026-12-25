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
        class="relative p-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors"
    >
        <i data-lucide="bell" class="w-4 h-4"></i>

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
        class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl border border-slate-200 bg-white shadow-xl z-40 overflow-hidden"
        style="display: none;"
    >
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50/70">
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold text-slate-900">Notifications</span>
                @if ($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 text-[11px] font-semibold">
                        {{ $unreadCount }} non {{ $unreadCount > 1 ? 'lues' : 'lue' }}
                    </span>
                @endif
            </div>

            @if ($unreadCount > 0 && Route::has($readAllRoute))
                <form method="POST" action="{{ route($readAllRoute) }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Tout lire
                    </button>
                </form>
            @endif
        </div>

        <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="px-4 py-3 {{ $isUnread ? 'bg-indigo-50/40' : 'bg-white' }} hover:bg-slate-50 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            @if (! empty($data['url']))
                                <a href="{{ $data['url'] }}" class="text-xs font-semibold text-slate-900 hover:text-indigo-700 block truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </a>
                            @else
                                <p class="text-xs font-semibold text-slate-900 truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </p>
                            @endif
                            @if (! empty($data['message']))
                                <p class="mt-0.5 text-xs text-slate-600 line-clamp-2">{{ $data['message'] }}</p>
                            @endif
                            <p class="mt-1 text-[11px] text-slate-400">
                                {{ $notification->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        @if ($isUnread && Route::has($readRoute))
                            <form method="POST" action="{{ route($readRoute, $notification->id) }}" class="shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    title="Marquer comme lue"
                                    class="p-1 rounded-lg text-indigo-600 hover:bg-indigo-100 transition-colors"
                                >
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-xs text-slate-500">
                    Aucune notification pour le moment.
                </div>
            @endforelse
        </div>

        @if (Route::has($indexRoute))
            <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/70 text-center">
                <a href="{{ route($indexRoute) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                    Voir toutes les notifications →
                </a>
            </div>
        @endif
    </div>
</div>

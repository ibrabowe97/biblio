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

    $styles = $admin
        ? [
            'bellButton' => 'relative p-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors',
            'dropdown' => 'rounded-2xl border-slate-200',
            'chrome' => 'border-slate-100 bg-slate-50/70',
            'heading' => 'text-slate-900',
            'pill' => 'bg-indigo-100 text-indigo-700',
            'accent' => 'text-indigo-600 hover:text-indigo-800',
            'divider' => 'divide-slate-100',
            'unread' => 'bg-indigo-50/40',
            'rowHover' => 'hover:bg-slate-50',
            'titleLink' => 'text-slate-900 hover:text-indigo-700',
            'titleText' => 'text-slate-900',
            'body' => 'text-slate-600',
            'timestamp' => 'text-slate-400',
            'markRead' => 'text-indigo-600 hover:bg-indigo-100',
            'empty' => 'text-slate-500',
        ]
        : [
            'bellButton' => 'relative p-2 rounded-lg border border-hairline bg-white text-muted hover:border-ink/30 hover:text-ink transition-colors',
            'dropdown' => 'rounded-xl border-hairline',
            'chrome' => 'border-hairline bg-paper',
            'heading' => 'text-ink',
            'pill' => 'bg-editorial/10 text-editorial',
            'accent' => 'text-editorial hover:text-editorial-hover',
            'divider' => 'divide-hairline',
            'unread' => 'bg-editorial/5',
            'rowHover' => 'hover:bg-paper',
            'titleLink' => 'text-ink hover:text-editorial',
            'titleText' => 'text-ink',
            'body' => 'text-muted',
            'timestamp' => 'text-muted/70',
            'markRead' => 'text-editorial hover:bg-editorial/10',
            'empty' => 'text-muted',
        ];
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
        class="{{ $styles['bellButton'] }}"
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
        class="absolute right-0 mt-2 w-80 sm:w-96 border bg-white shadow-xl z-40 overflow-hidden {{ $styles['dropdown'] }}"
        style="display: none;"
    >
        <div class="px-4 py-3 border-b {{ $styles['chrome'] }} flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold {{ $styles['heading'] }}">Notifications</span>
                @if ($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $styles['pill'] }}">
                        {{ $unreadCount }} non {{ $unreadCount > 1 ? 'lues' : 'lue' }}
                    </span>
                @endif
            </div>

            @if ($unreadCount > 0 && Route::has($readAllRoute))
                <form method="POST" action="{{ route($readAllRoute) }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium {{ $styles['accent'] }}">
                        Tout lire
                    </button>
                </form>
            @endif
        </div>

        <div class="divide-y {{ $styles['divider'] }} max-h-80 overflow-y-auto">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="px-4 py-3 {{ $isUnread ? $styles['unread'] : 'bg-white' }} {{ $styles['rowHover'] }} transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0 flex-1">
                            @if (! empty($data['url']))
                                <a href="{{ $data['url'] }}" class="text-xs font-medium {{ $styles['titleLink'] }} block truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </a>
                            @else
                                <p class="text-xs font-medium {{ $styles['titleText'] }} truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </p>
                            @endif
                            @if (! empty($data['message']))
                                <p class="mt-0.5 text-xs {{ $styles['body'] }} line-clamp-2">{{ $data['message'] }}</p>
                            @endif
                            <p class="mt-1 text-[11px] {{ $styles['timestamp'] }}">
                                {{ $notification->created_at?->diffForHumans() }}
                            </p>
                        </div>

                        @if ($isUnread && Route::has($readRoute))
                            <form method="POST" action="{{ route($readRoute, $notification->id) }}" class="shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    title="Marquer comme lue"
                                    class="p-1 rounded-lg transition-colors {{ $styles['markRead'] }}"
                                >
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-xs {{ $styles['empty'] }}">
                    Aucune notification pour le moment.
                </div>
            @endforelse
        </div>

        @if (Route::has($indexRoute))
            <div class="px-4 py-2.5 border-t {{ $styles['chrome'] }} text-center">
                <a href="{{ route($indexRoute) }}" class="text-xs font-medium {{ $styles['accent'] }}">
                    Voir toutes les notifications →
                </a>
            </div>
        @endif
    </div>
</div>

@extends('layouts.admin')

@section('title', 'Notifications — Administration BiblioHub')
@section('page_title', 'Notifications administrateur')

@section('topbar_actions')
    @if (($unreadNotificationsCount ?? 0) > 0)
        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors">
                <i data-lucide="check-check" class="w-4 h-4"></i>
                <span>Tout marquer comme lu</span>
            </button>
        </form>
    @endif
@endsection

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Centre de notifications</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Suivi des soumissions de documents, re-soumissions et événements de modération.
                </p>
            </div>
            @if (($unreadNotificationsCount ?? 0) > 0)
                <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                    {{ $unreadNotificationsCount }} non {{ $unreadNotificationsCount > 1 ? 'lues' : 'lue' }}
                </span>
            @endif
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $isUnread ? 'bg-indigo-50/40' : 'bg-white' }}">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            @if ($isUnread)
                                <span class="w-2 h-2 rounded-full bg-indigo-600 shrink-0" aria-label="Non lue"></span>
                            @endif
                            <p class="text-sm font-semibold text-slate-900">
                                {{ $data['title'] ?? 'Notification' }}
                            </p>
                        </div>
                        @if (! empty($data['message']))
                            <p class="mt-1 text-sm text-slate-600">{{ $data['message'] }}</p>
                        @endif
                        <p class="mt-1.5 text-xs text-slate-400">
                            {{ $notification->created_at?->format('d/m/Y à H:i') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if (! empty($data['url']))
                            <a href="{{ $data['url'] }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700">
                                Consulter
                            </a>
                        @endif

                        @if ($isUnread)
                            <form method="POST" action="{{ route('admin.notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition-colors">
                                    Marquer comme lue
                                </button>
                            </form>
                        @else
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 text-xs font-medium">Lue</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center">
                    <p class="text-sm text-slate-500">Aucune notification administrateur pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    @if ($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
@endsection

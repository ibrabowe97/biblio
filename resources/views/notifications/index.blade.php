@extends('layouts.app')

@section('title', 'Mes notifications — '.$brand->name())
@section('page_title', 'Mes notifications')

@section('topbar_actions')
    @if (($unreadNotificationsCount ?? 0) > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors">
                <i data-lucide="check-check" class="w-4 h-4"></i>
                <span>Tout marquer comme lu</span>
            </button>
        </form>
    @endif
@endsection

@section('content')
    <x-notifications-list
        :notifications="$notifications"
        :unread-count="$unreadNotificationsCount ?? 0"
        heading="Notifications récentes"
        subheading="Suivez la modération de vos documents, les avis reçus et les alertes liées à votre compte."
        empty-message="Vous n’avez aucune notification pour le moment."
        read-route-name="notifications.read"
    />
@endsection

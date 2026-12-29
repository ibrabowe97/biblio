@extends('layouts.app')

@section('title', 'Lecture : '.$document->title.' — '.$brand->name())
@section('page_title', $document->title)

@push('head')
    @vite(['resources/js/pdf-reader.js'])
@endpush

@section('topbar_actions')
    <a href="{{ route('documents.show', $document) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Fiche document</span>
    </a>
@endsection

@section('content')
    <x-pdf-reader
        :pdf-url="$pdfUrl"
        :progress-url="auth()->check() ? route('history.store', $document) : ''"
        :initial-page="$initialPage"
        :show-themes="true"
    />
@endsection

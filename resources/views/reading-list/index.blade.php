@extends('layouts.app')

@section('title', 'Ma liste de lecture — BiblioHub')
@section('page_title', 'Ma liste de lecture')

@section('content')
    @if ($documents->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <p class="text-slate-600 font-medium">Votre liste de lecture est vide pour le moment.</p>
            <a href="{{ route('catalog.index') }}" class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Explorer le catalogue
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($documents as $document)
                <x-document-card :document="$document" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $documents->links() }}
        </div>
    @endif
@endsection

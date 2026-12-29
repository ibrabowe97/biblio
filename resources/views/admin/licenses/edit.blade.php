@extends('layouts.admin')

@section('title', 'Modifier la licence — Administration '.$brand->name())
@section('page_title', 'Modifier la licence')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-4">
            <a href="{{ route('admin.licenses.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 hover:text-indigo-600">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Retour aux licences</span>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.licenses.update', $license) }}" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nom <span class="text-rose-500">*</span></label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $license->name) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('name')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Code unique <span class="text-rose-500">*</span> <span class="text-xs text-slate-400">(converti en majuscules)</span></label>
                <input
                    id="code"
                    type="text"
                    name="code"
                    value="{{ old('code', $license->code) }}"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-mono uppercase focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('code')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="url" class="block text-sm font-medium text-slate-700 mb-1">URL officielle</label>
                <input
                    id="url"
                    type="url"
                    name="url"
                    value="{{ old('url', $license->url) }}"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >
                @error('url')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100"
                >{{ old('description', $license->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2.5">
                <input type="hidden" name="is_active" value="0">
                <input
                    id="is_active"
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $license->is_active))
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                >
                <label for="is_active" class="text-sm font-medium text-slate-700">Licence active</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <a href="{{ route('admin.licenses.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-semibold text-slate-700">
                    Annuler
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition-colors">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
@endsection

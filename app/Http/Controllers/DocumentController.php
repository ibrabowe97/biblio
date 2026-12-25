<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Document;
use App\Models\Domain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    public function create(): View
    {
        $domains = Domain::orderBy('name')->get();

        return view('documents.create', compact('domains'));
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $pdfPath = $request->file('pdf')->store('pdfs', 'local');
        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        $document = $request->user()->documents()->create([
            'domain_id' => $request->integer('domain_id'),
            'title' => $request->string('title')->toString(),
            'author' => $request->string('author')->toString(),
            'publisher' => $request->string('publisher')->toString(),
            'published_year' => $request->integer('published_year'),
            'description' => $request->string('description')->toString(),
            'cover_path' => $coverPath,
            'pdf_path' => $pdfPath,
            'page_count' => $request->filled('page_count') ? $request->integer('page_count') : null,
        ]);

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document publié avec succès.');
    }

    public function show(Document $document): View
    {
        $document->increment('views_count');
        $document->load(['domain', 'user', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        $user = Auth::user();
        $inReadingList = $user ? $user->readingList()->where('document_id', $document->id)->exists() : false;
        $isFavorite = $user ? $user->favorites()->where('document_id', $document->id)->exists() : false;
        $userReview = $user ? $document->reviews()->where('user_id', $user->id)->first() : null;
        $readingHistory = $user ? $document->readingHistories()->where('user_id', $user->id)->first() : null;

        return view('documents.show', compact(
            'document',
            'inReadingList',
            'isFavorite',
            'userReview',
            'readingHistory',
        ));
    }

    public function edit(Document $document): View
    {
        Gate::authorize('update', $document);

        $domains = Domain::orderBy('name')->get();

        return view('documents.edit', compact('document', 'domains'));
    }

    public function update(UpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        $data = $request->safe()->only([
            'domain_id',
            'title',
            'author',
            'publisher',
            'published_year',
            'description',
            'page_count',
        ]);

        if ($request->hasFile('pdf')) {
            if ($document->pdf_path && $document->pdf_path !== 'pdfs/demo-sample.pdf') {
                Storage::disk('local')->delete($document->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf')->store('pdfs', 'local');
        }

        if ($request->hasFile('cover')) {
            if ($document->cover_path) {
                Storage::disk('public')->delete($document->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $document->update($data);

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document mis à jour.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        if ($document->pdf_path && $document->pdf_path !== 'pdfs/demo-sample.pdf') {
            Storage::disk('local')->delete($document->pdf_path);
        }

        if ($document->cover_path) {
            Storage::disk('public')->delete($document->cover_path);
        }

        $document->delete();

        return redirect()
            ->route('profile.show')
            ->with('status', 'Document supprimé.');
    }

    public function read(Document $document): View
    {
        $document->load(['domain', 'user']);
        $history = Auth::user()
            ? $document->readingHistories()->where('user_id', Auth::id())->first()
            : null;

        $initialPage = $history?->current_page ?? 1;

        return view('documents.read', compact('document', 'initialPage'));
    }

    public function streamPdf(Document $document): BinaryFileResponse
    {
        abort_unless(Storage::disk('local')->exists($document->pdf_path), 404);

        return response()->file(
            Storage::disk('local')->path($document->pdf_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="document-'.$document->id.'.pdf"',
            ],
        );
    }
}

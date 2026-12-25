<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Notifications\DocumentSubmittedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    public function create(Request $request): View
    {
        $user = $request->user();
        $canPublish = $user->canPublishDocuments();
        $domains = Domain::active()->orderBy('name')->get();
        $publishers = Publisher::active()->orderBy('name')->get();
        $licenses = License::active()->orderBy('name')->get();

        return view('documents.create', compact(
            'user',
            'canPublish',
            'domains',
            'publishers',
            'licenses',
        ));
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $pdfPath = $request->file('pdf')->store('pdfs', 'local');
        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        $document = $request->user()->documents()->create([
            'domain_id' => $request->integer('domain_id'),
            'publisher_id' => $request->integer('publisher_id'),
            'license_id' => $request->integer('license_id'),
            'title' => $request->string('title')->toString(),
            'author' => $request->string('author')->toString(),
            'published_year' => $request->integer('published_year'),
            'description' => $request->string('description')->toString(),
            'cover_path' => $coverPath,
            'pdf_path' => $pdfPath,
            'page_count' => $request->filled('page_count') ? $request->integer('page_count') : null,
            'status' => DocumentStatus::Pending,
        ]);

        $document->loadMissing('user');
        $activeAdmins = User::admins()->active()->get();
        if ($activeAdmins->isNotEmpty()) {
            Notification::send($activeAdmins, new DocumentSubmittedNotification($document, resubmitted: false));
        }

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document soumis avec succès. Il est en attente de modération avant publication publique.');
    }

    public function show(Document $document): View
    {
        Gate::authorize('view', $document);

        $document->increment('views_count');
        $document->load(['domain', 'publisher', 'license', 'user', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        $user = Auth::user();
        $inReadingList = $user ? $user->readingList()->where('document_id', $document->id)->exists() : false;
        $isFavorite = $user ? $user->favorites()->where('document_id', $document->id)->exists() : false;
        $userReview = $user ? $document->reviews()->where('user_id', $user->id)->first() : null;
        $readingHistory = $user ? $document->readingHistories()->where('user_id', $user->id)->first() : null;
        $pdfUrl = $document->signedPdfUrl();

        return view('documents.show', compact(
            'document',
            'inReadingList',
            'isFavorite',
            'userReview',
            'readingHistory',
            'pdfUrl',
        ));
    }

    public function edit(Document $document): View
    {
        Gate::authorize('update', $document);

        $domains = Domain::active()->orderBy('name')->get();
        $publishers = Publisher::active()->orderBy('name')->get();
        $licenses = License::active()->orderBy('name')->get();

        return view('documents.edit', compact('document', 'domains', 'publishers', 'licenses'));
    }

    public function update(UpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        Gate::authorize('update', $document);

        $data = $request->safe()->only([
            'domain_id',
            'publisher_id',
            'license_id',
            'title',
            'author',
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

        $resubmitted = $document->status === DocumentStatus::ChangesRequested
            && (! $request->user()->isAdmin() || $request->user()->id === $document->user_id);

        if ($resubmitted) {
            $data['status'] = DocumentStatus::Pending;
        }

        $document->update($data);

        if ($resubmitted && ! $request->user()->isAdmin()) {
            $document->loadMissing('user');
            $activeAdmins = User::admins()->active()->get();
            if ($activeAdmins->isNotEmpty()) {
                Notification::send($activeAdmins, new DocumentSubmittedNotification($document, resubmitted: true));
            }
        }

        return redirect()
            ->route('documents.show', $document)
            ->with(
                'status',
                $resubmitted
                    ? 'Document modifié et re-soumis pour modération.'
                    : 'Document mis à jour.',
            );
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
        Gate::authorize('streamPdf', $document);

        $document->load(['domain', 'publisher', 'license', 'user']);
        $history = Auth::user()
            ? $document->readingHistories()->where('user_id', Auth::id())->first()
            : null;

        $initialPage = $history?->current_page ?? 1;
        $pdfUrl = $document->signedPdfUrl();

        return view('documents.read', compact('document', 'initialPage', 'pdfUrl'));
    }

    public function streamPdf(Document $document): BinaryFileResponse
    {
        Gate::authorize('streamPdf', $document);

        abort_unless(Storage::disk('local')->exists($document->pdf_path), 404);

        return response()->file(
            Storage::disk('local')->path($document->pdf_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="document-'.$document->id.'.pdf"',
                'Accept-Ranges' => 'bytes',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUpdateDocumentRequest;
use App\Http\Requests\Admin\RejectDocumentRequest;
use App\Http\Requests\Admin\RequestChangesDocumentRequest;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Notifications\DocumentModeratedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentModerationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => $request->query('status'),
            'domain' => $request->query('domain'),
            'publisher' => $request->query('publisher'),
            'q' => $request->query('q'),
        ];

        $validStatus = DocumentStatus::tryFrom((string) ($filters['status'] ?? ''));

        $documents = Document::query()
            ->with(['domain', 'publisher', 'license', 'user', 'moderator'])
            ->when($validStatus, fn ($query) => $query->where('status', $validStatus->value))
            ->filter([
                'domain' => $filters['domain'],
                'publisher' => $filters['publisher'],
                'q' => $filters['q'],
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusCounts = [
            'all' => Document::query()->count(),
            'pending' => Document::query()->where('status', DocumentStatus::Pending->value)->count(),
            'changes_requested' => Document::query()->where('status', DocumentStatus::ChangesRequested->value)->count(),
            'approved' => Document::query()->where('status', DocumentStatus::Approved->value)->count(),
            'rejected' => Document::query()->where('status', DocumentStatus::Rejected->value)->count(),
        ];

        $domains = Domain::query()->orderBy('name')->get();
        $publishers = Publisher::query()->orderBy('name')->get();

        return view('admin.documents.index', compact(
            'documents',
            'filters',
            'statusCounts',
            'domains',
            'publishers',
        ));
    }

    public function show(Document $document): View
    {
        Gate::authorize('moderate', $document);

        $document->load(['domain', 'publisher', 'license', 'user', 'moderator']);
        $pdfUrl = $document->signedPdfUrl();

        return view('admin.documents.show', compact('document', 'pdfUrl'));
    }

    public function approve(Request $request, Document $document): RedirectResponse
    {
        Gate::authorize('moderate', $document);

        if (! $document->status->canTransitionTo(DocumentStatus::Approved)) {
            return redirect()
                ->route('admin.documents.show', $document)
                ->with('error', 'Ce document ne peut pas être approuvé depuis son statut actuel.');
        }

        $document->update([
            'status' => DocumentStatus::Approved,
            'moderation_note' => null,
            'moderated_by' => $request->user()->id,
            'moderated_at' => now(),
        ]);

        $document->loadMissing('user');
        $document->user?->notify(new DocumentModeratedNotification($document));

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('status', 'Document approuvé et publié dans le catalogue public.');
    }

    public function reject(RejectDocumentRequest $request, Document $document): RedirectResponse
    {
        if (! $document->status->canTransitionTo(DocumentStatus::Rejected)) {
            return redirect()
                ->route('admin.documents.show', $document)
                ->with('error', 'Ce document ne peut pas être rejeté depuis son statut actuel.');
        }

        $document->update([
            'status' => DocumentStatus::Rejected,
            'moderation_note' => $request->string('moderation_note')->trim()->toString(),
            'moderated_by' => $request->user()->id,
            'moderated_at' => now(),
        ]);

        $document->loadMissing('user');
        $document->user?->notify(new DocumentModeratedNotification($document));

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('status', 'Document rejeté. L’auteur a été notifié du motif.');
    }

    public function requestChanges(RequestChangesDocumentRequest $request, Document $document): RedirectResponse
    {
        if (! $document->status->canTransitionTo(DocumentStatus::ChangesRequested)) {
            return redirect()
                ->route('admin.documents.show', $document)
                ->with('error', 'Impossible de demander des modifications depuis le statut actuel du document.');
        }

        $document->update([
            'status' => DocumentStatus::ChangesRequested,
            'moderation_note' => $request->string('moderation_note')->trim()->toString(),
            'moderated_by' => $request->user()->id,
            'moderated_at' => now(),
        ]);

        $document->loadMissing('user');
        $document->user?->notify(new DocumentModeratedNotification($document));

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('status', 'Demande de modifications envoyée à l’auteur.');
    }

    public function edit(Document $document): View
    {
        Gate::authorize('update', $document);

        $domains = Domain::active()->orderBy('name')->get();
        $publishers = Publisher::active()->orderBy('name')->get();
        $licenses = License::active()->orderBy('name')->get();

        return view('admin.documents.edit', compact('document', 'domains', 'publishers', 'licenses'));
    }

    public function update(AdminUpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        $data = $request->safe()->only([
            'title',
            'author',
            'domain_id',
            'publisher_id',
            'license_id',
            'published_year',
            'description',
            'page_count',
        ]);

        if ($request->hasFile('cover')) {
            if ($document->cover_path) {
                Storage::disk('public')->delete($document->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $approveAfterSave = $request->boolean('approve_after_save');

        if ($approveAfterSave) {
            if ($document->status !== DocumentStatus::Approved && ! $document->status->canTransitionTo(DocumentStatus::Approved)) {
                return redirect()
                    ->route('admin.documents.show', $document)
                    ->with('error', 'Ce document ne peut pas être approuvé depuis son statut actuel.');
            }

            $data['status'] = DocumentStatus::Approved;
            $data['moderation_note'] = null;
            $data['moderated_by'] = $request->user()->id;
            $data['moderated_at'] = now();
        }

        $document->update($data);

        if ($approveAfterSave) {
            $document->loadMissing('user');
            $document->user?->notify(new DocumentModeratedNotification($document));

            return redirect()
                ->route('admin.documents.show', $document)
                ->with('status', 'Document modifié et approuvé avec succès.');
        }

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('status', 'Métadonnées du document mises à jour.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('status', 'Document supprimé définitivement.');
    }
}

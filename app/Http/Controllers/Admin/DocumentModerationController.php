<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUpdateDocumentRequest;
use App\Http\Requests\Admin\RejectDocumentRequest;
use App\Http\Requests\Admin\RequestChangesDocumentRequest;
use App\Models\Document;
use App\Models\Domain;
use App\Models\Publisher;
use App\Models\User;
use App\Notifications\DocumentModeratedNotification;
use App\Support\ActiveReferences;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DocumentModerationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = ActiveReferences::sanitizeFilters($request, ['status', 'domain', 'publisher', 'q']);

        $validStatus = $filters['status'] !== null ? DocumentStatus::tryFrom($filters['status']) : null;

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

        return $this->transitionDocument(
            $document,
            DocumentStatus::Approved,
            null,
            $request->user(),
            'Document approuvé et publié dans le catalogue public.',
        );
    }

    public function reject(RejectDocumentRequest $request, Document $document): RedirectResponse
    {
        return $this->transitionDocument(
            $document,
            DocumentStatus::Rejected,
            $request->string('moderation_note')->trim()->toString(),
            $request->user(),
            'Document rejeté. L’auteur a été notifié du motif.',
        );
    }

    public function requestChanges(RequestChangesDocumentRequest $request, Document $document): RedirectResponse
    {
        return $this->transitionDocument(
            $document,
            DocumentStatus::ChangesRequested,
            $request->string('moderation_note')->trim()->toString(),
            $request->user(),
            'Demande de modifications envoyée à l’auteur.',
        );
    }

    public function edit(Document $document): View
    {
        Gate::authorize('update', $document);

        return view('admin.documents.edit', [
            'document' => $document,
            ...ActiveReferences::forAdminEdit($document),
        ]);
    }

    public function update(AdminUpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        $approveAfterSave = $request->boolean('approve_after_save');
        $shouldApprove = $approveAfterSave && $document->status !== DocumentStatus::Approved;

        if ($shouldApprove && ! $document->status->canTransitionTo(DocumentStatus::Approved)) {
            return redirect()
                ->route('admin.documents.show', $document)
                ->with('error', 'Ce document ne peut pas être approuvé depuis son statut actuel.');
        }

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
            Document::deleteStoredFileIfUnused('public', 'cover_path', $document->cover_path, $document->id);
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $document->update($data);

        if ($shouldApprove) {
            return $this->transitionDocument(
                $document,
                DocumentStatus::Approved,
                null,
                $request->user(),
                'Document modifié et approuvé avec succès.',
            );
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

    private function transitionDocument(
        Document $document,
        DocumentStatus $target,
        ?string $note,
        User $moderator,
        string $flashMessage,
    ): RedirectResponse {
        if (! $document->status->canTransitionTo($target)) {
            $errorMessage = match ($target) {
                DocumentStatus::Approved => 'Ce document ne peut pas être approuvé depuis son statut actuel.',
                DocumentStatus::Rejected => 'Ce document ne peut pas être rejeté depuis son statut actuel.',
                DocumentStatus::ChangesRequested => 'Impossible de demander des modifications depuis le statut actuel du document.',
                default => 'Transition de statut impossible depuis le statut actuel du document.',
            };

            return redirect()
                ->route('admin.documents.show', $document)
                ->with('error', $errorMessage);
        }

        $document->update([
            'status' => $target,
            'moderation_note' => $note,
            'moderated_by' => $moderator->id,
            'moderated_at' => now(),
        ]);

        $document->loadMissing('user');
        $document->user?->notify(new DocumentModeratedNotification($document));

        return redirect()
            ->route('admin.documents.show', $document)
            ->with('status', $flashMessage);
    }
}

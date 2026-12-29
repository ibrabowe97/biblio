<?php

namespace Tests\Feature;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentModerationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_filter_and_inspect_documents_with_pdf_preview(): void
    {
        $admin = User::factory()->admin()->create();
        $domainInfo = Domain::factory()->create(['name' => 'Informatique']);
        $domainDroit = Domain::factory()->create(['name' => 'Droit']);
        $publisherA = Publisher::factory()->create(['name' => 'Presses Universitaires']);
        $publisherB = Publisher::factory()->create(['name' => 'Éditions Savoir']);
        $license = License::factory()->create();

        $pendingDoc = Document::factory()->pending()->create([
            'title' => 'Architecture Laravel Moderne',
            'domain_id' => $domainInfo->id,
            'publisher_id' => $publisherA->id,
            'license_id' => $license->id,
        ]);

        $approvedDoc = Document::factory()->approved()->create([
            'title' => 'Manuel de Droit Civil',
            'domain_id' => $domainDroit->id,
            'publisher_id' => $publisherB->id,
            'license_id' => $license->id,
        ]);

        // Liste globale + filtre par statut, domaine, éditeur et recherche
        $this->actingAs($admin, 'admin')
            ->get(route('admin.documents.index', [
                'status' => 'pending',
                'domain' => $domainInfo->id,
                'publisher' => $publisherA->id,
                'q' => 'Laravel',
            ]))
            ->assertOk()
            ->assertSee('Architecture Laravel Moderne')
            ->assertDontSee('Manuel de Droit Civil')
            ->assertSee('data-smart-select', false);

        // Vue détail de modération avec lecteur PDF.js embarqué et URL signée
        $this->actingAs($admin, 'admin')
            ->get(route('admin.documents.show', $pendingDoc))
            ->assertOk()
            ->assertSee('Architecture Laravel Moderne')
            ->assertSee('id="pdf-reader-root"', false)
            ->assertSee('/documents/'.$pendingDoc->id.'/pdf?expires=', false)
            ->assertSee('Approuver')
            ->assertSee('Rejeter')
            ->assertSee('Demander des changements')
            ->assertSee('Modifier puis valider');
    }

    public function test_admin_can_approve_pending_document_and_notify_author(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $document = Document::factory()->pending()->for($author)->create([
            'title' => 'Cours de Statistiques Appliquées',
        ]);

        // Invisible dans le catalogue public avant approbation
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('Cours de Statistiques Appliquées');

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.documents.approve', $document));

        $response->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame(DocumentStatus::Approved, $document->status);
        $this->assertSame($admin->id, $document->moderated_by);
        $this->assertNotNull($document->moderated_at);

        // L'auteur reçoit une notification database
        $this->assertSame(1, $author->unreadNotifications()->count());
        $notification = $author->notifications()->firstOrFail();
        $this->assertSame('document_moderated', $notification->data['type']);
        $this->assertSame('approved', $notification->data['status']);
        $this->assertSame($document->id, $notification->data['document_id']);
        $this->assertSame(route('documents.show', $document), $notification->data['url']);

        // Désormais visible dans le catalogue public
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Cours de Statistiques Appliquées');
    }

    public function test_rejection_requires_mandatory_reason_and_notifies_author(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $document = Document::factory()->pending()->for($author)->create([
            'title' => 'Document hors charte',
        ]);

        // Motif vide -> erreur de validation
        $this->actingAs($admin, 'admin')
            ->from(route('admin.documents.show', $document))
            ->post(route('admin.documents.reject', $document), [
                'moderation_note' => '   ',
            ])
            ->assertRedirect(route('admin.documents.show', $document))
            ->assertSessionHasErrors('moderation_note');

        $this->assertSame(DocumentStatus::Pending, $document->fresh()->status);
        $this->assertSame(0, $author->notifications()->count());

        // Rejet avec motif obligatoire
        $this->actingAs($admin, 'admin')
            ->post(route('admin.documents.reject', $document), [
                'moderation_note' => 'Contenu protégé par droit d’auteur sans autorisation.',
            ])
            ->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame(DocumentStatus::Rejected, $document->status);
        $this->assertSame('Contenu protégé par droit d’auteur sans autorisation.', $document->moderation_note);
        $this->assertSame($admin->id, $document->moderated_by);
        $this->assertNotNull($document->moderated_at);

        $this->assertSame(1, $author->unreadNotifications()->count());
        $notification = $author->notifications()->firstOrFail();
        $this->assertSame('rejected', $notification->data['status']);
        $this->assertSame('Contenu protégé par droit d’auteur sans autorisation.', $notification->data['moderation_note']);
        $this->assertStringContainsString('Contenu protégé par droit d’auteur sans autorisation.', $notification->data['message']);
        $this->assertSame(route('documents.show', $document), $notification->data['url']);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertDontSee('Document hors charte');
    }

    public function test_request_changes_requires_mandatory_note_and_author_resubmission_notifies_admins(): void
    {
        $admin = User::factory()->admin()->create();
        $suspendedAdmin = User::factory()->admin()->suspended()->create();
        $author = User::factory()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $document = Document::factory()->pending()->for($author)->create([
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'title' => 'Guide Git pour débutants',
        ]);

        // Note vide -> erreur de validation
        $this->actingAs($admin, 'admin')
            ->from(route('admin.documents.show', $document))
            ->post(route('admin.documents.request-changes', $document), [
                'moderation_note' => '',
            ])
            ->assertRedirect(route('admin.documents.show', $document))
            ->assertSessionHasErrors('moderation_note');

        $this->assertSame(DocumentStatus::Pending, $document->fresh()->status);

        // Demande de modifications valide -> statut changes_requested + notification auteur
        $this->actingAs($admin, 'admin')
            ->post(route('admin.documents.request-changes', $document), [
                'moderation_note' => 'Merci de détailler le sommaire dans la description.',
            ])
            ->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame(DocumentStatus::ChangesRequested, $document->status);
        $this->assertSame('Merci de détailler le sommaire dans la description.', $document->moderation_note);
        $this->assertSame($admin->id, $document->moderated_by);
        $this->assertNotNull($document->moderated_at);

        $this->assertSame(1, $author->unreadNotifications()->count());
        $authorNotification = $author->notifications()->firstOrFail();
        $this->assertSame('changes_requested', $authorNotification->data['status']);
        $this->assertSame('Merci de détailler le sommaire dans la description.', $authorNotification->data['moderation_note']);
        $this->assertSame(route('documents.edit', $document), $authorNotification->data['url']);

        // L'auteur modifie et re-soumet le document -> repasse en pending + admins actifs notifiés
        $this->actingAs($author)
            ->put(route('documents.update', $document), [
                'title' => 'Guide Git complet pour débutants',
                'author' => $document->author,
                'domain_id' => $domain->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
                'published_year' => 2025,
                'description' => 'Chapitre 1 : Bases Git. Chapitre 2 : Branches et fusions.',
            ])
            ->assertRedirect(route('documents.show', $document));

        $this->assertSame(DocumentStatus::Pending, $document->fresh()->status);
        $this->assertSame(1, $admin->unreadNotifications()->count());
        $this->assertSame(0, $suspendedAdmin->notifications()->count());

        $adminNotification = $admin->notifications()->firstOrFail();
        $this->assertSame('document_resubmitted', $adminNotification->data['type']);
        $this->assertSame($document->id, $adminNotification->data['document_id']);
        $this->assertSame(route('admin.documents.show', $document), $adminNotification->data['url']);
    }

    public function test_full_end_to_end_moderation_lifecycle_from_submission_to_admin_edit_and_approve(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $domain1 = Domain::factory()->create(['name' => 'Sciences']);
        $domain2 = Domain::factory()->create(['name' => 'Mathématiques']);
        $inactiveDomain = Domain::factory()->inactive()->create(['name' => 'Archive']);
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $pdfFile = UploadedFile::fake()->createWithContent(
            'analyse-reelle.pdf',
            SamplePdfGenerator::buildMultiPagePdf(['Analyse reelle - Tome 1']),
        );

        // 1. Soumission par le client -> statut pending + admin notifié
        $this->actingAs($author)->post(route('documents.store'), [
            'title' => 'Analyse Réelle Brouillon',
            'author' => 'Moussa Traoré',
            'domain_id' => $domain1->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'license_attestation' => '1',
            'published_year' => 2024,
            'description' => 'Version initiale du cours.',
            'pdf' => $pdfFile,
        ])->assertRedirect();

        $document = Document::query()->where('title', 'Analyse Réelle Brouillon')->firstOrFail();
        $this->assertSame(DocumentStatus::Pending, $document->status);
        $this->assertSame(1, $admin->unreadNotifications()->count());

        // 2. L'admin demande des changements -> auteur notifié
        $this->actingAs($admin, 'admin')->post(route('admin.documents.request-changes', $document), [
            'moderation_note' => 'Corriger le titre et préciser le niveau universitaire.',
        ])->assertRedirect(route('admin.documents.show', $document));

        $this->assertSame(DocumentStatus::ChangesRequested, $document->fresh()->status);
        $this->assertSame(1, $author->unreadNotifications()->count());

        // 3. L'auteur modifie et re-soumet -> repasse en pending + admin re-notifié
        $this->actingAs($author)->put(route('documents.update', $document), [
            'title' => 'Analyse Réelle L1',
            'author' => 'Moussa Traoré',
            'domain_id' => $domain1->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
            'published_year' => 2025,
            'description' => 'Cours complet d’analyse réelle pour la licence 1.',
        ])->assertRedirect(route('documents.show', $document));

        $this->assertSame(DocumentStatus::Pending, $document->fresh()->status);
        $this->assertSame(2, $admin->unreadNotifications()->count());

        // 4. L'admin accède au formulaire d'édition back-office
        $this->actingAs($admin, 'admin')
            ->get(route('admin.documents.edit', $document))
            ->assertOk()
            ->assertSee('Analyse Réelle L1')
            ->assertSee('Enregistrer et approuver')
            ->assertSee('data-smart-select', false);

        // 5. Validation ActiveReferenceExists sur un domaine inactif
        $this->actingAs($admin, 'admin')
            ->from(route('admin.documents.edit', $document))
            ->put(route('admin.documents.update', $document), [
                'title' => 'Analyse Réelle L1',
                'author' => 'Moussa Traoré',
                'domain_id' => $inactiveDomain->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
                'published_year' => 2025,
                'description' => 'Cours complet.',
            ])
            ->assertRedirect(route('admin.documents.edit', $document))
            ->assertSessionHasErrors('domain_id');

        // 6. Enregistrer sans approuver -> métadonnées mises à jour, reste en attente, pas de nouvelle notif auteur
        $this->actingAs($admin, 'admin')
            ->put(route('admin.documents.update', $document), [
                'title' => 'Analyse Réelle — Licence 1',
                'author' => 'Pr. Moussa Traoré',
                'domain_id' => $domain2->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
                'published_year' => 2025,
                'description' => 'Cours révisé et vérifié par l’équipe éditoriale.',
            ])
            ->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame('Analyse Réelle — Licence 1', $document->title);
        $this->assertSame($domain2->id, $document->domain_id);
        $this->assertSame(DocumentStatus::Pending, $document->status);
        $this->assertSame(1, $author->unreadNotifications()->count());

        // 7. Modifier + couverture + "Enregistrer et approuver" (approve_after_save=1)
        $cover = UploadedFile::fake()->image('couverture.jpg', 400, 600);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.documents.update', $document), [
                'title' => 'Analyse Réelle — Licence 1 (Édition officielle)',
                'author' => 'Pr. Moussa Traoré',
                'domain_id' => $domain2->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
                'published_year' => 2025,
                'description' => 'Cours officiel d’analyse réelle pour la licence 1.',
                'cover' => $cover,
                'approve_after_save' => '1',
            ])
            ->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame('Analyse Réelle — Licence 1 (Édition officielle)', $document->title);
        $this->assertSame(DocumentStatus::Approved, $document->status);
        $this->assertSame($admin->id, $document->moderated_by);
        $this->assertNotNull($document->moderated_at);
        $this->assertNotNull($document->cover_path);
        Storage::disk('public')->assertExists($document->cover_path);

        // L'auteur reçoit la notification d'approbation
        $this->assertSame(2, $author->unreadNotifications()->count());
        $statuses = $author->notifications()->get()->pluck('data.status')->all();
        $this->assertContains('changes_requested', $statuses);
        $this->assertContains('approved', $statuses);

        // Désormais visible dans le catalogue public
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Analyse Réelle — Licence 1 (Édition officielle)');
    }

    public function test_admin_can_delete_document_and_clean_up_physical_files(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $pdfPath = 'pdfs/to-delete-admin.pdf';
        $coverPath = 'covers/to-delete-admin.jpg';

        Storage::disk('local')->put($pdfPath, SamplePdfGenerator::buildMultiPagePdf(['A supprimer']));
        Storage::disk('public')->put($coverPath, 'fake-image-content');

        $document = Document::factory()->pending()->create([
            'pdf_path' => $pdfPath,
            'cover_path' => $coverPath,
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.documents.destroy', $document))
            ->assertRedirect(route('admin.documents.index'));

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing($pdfPath);
        Storage::disk('public')->assertMissing($coverPath);
    }

    public function test_admin_can_edit_and_approve_document_linked_to_deactivated_references_while_rejecting_other_inactive_references(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();

        $linkedDomain = Domain::factory()->create(['name' => 'Domaine Archivé Lié']);
        $linkedPublisher = Publisher::factory()->create(['name' => 'Éditeur Archivé Lié']);
        $linkedLicense = License::factory()->create(['name' => 'Licence Archivée Liée', 'code' => 'OLD-LIC']);

        $otherInactiveDomain = Domain::factory()->inactive()->create(['name' => 'Autre Domaine Inactif']);
        Domain::factory()->create(['name' => 'Domaine Actif']);
        Publisher::factory()->create(['name' => 'Éditeur Actif']);
        License::factory()->create(['name' => 'Licence Active', 'code' => 'ACT-LIC']);

        $document = Document::factory()->pending()->for($author)->create([
            'title' => 'Document Ancien Référentiel',
            'author' => 'Auteur Test',
            'domain_id' => $linkedDomain->id,
            'publisher_id' => $linkedPublisher->id,
            'license_id' => $linkedLicense->id,
            'published_year' => 2024,
            'description' => 'Description initiale.',
        ]);

        // Deactivate all 3 linked references after submission
        $linkedDomain->update(['is_active' => false]);
        $linkedPublisher->update(['is_active' => false]);
        $linkedLicense->update(['is_active' => false]);

        // Admin edit form shows deactivated linked references pre-selected
        $editHtml = $this->actingAs($admin, 'admin')
            ->get(route('admin.documents.edit', $document))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Domaine Archivé Lié', $editHtml);
        $this->assertStringContainsString('Éditeur Archivé Lié', $editHtml);
        $this->assertStringContainsString('Licence Archivée Liée (OLD-LIC)', $editHtml);
        $this->assertStringNotContainsString('Autre Domaine Inactif', $editHtml);

        // Switching to a DIFFERENT inactive domain is still rejected
        $this->actingAs($admin, 'admin')
            ->from(route('admin.documents.edit', $document))
            ->put(route('admin.documents.update', $document), [
                'title' => 'Document Ancien Référentiel',
                'author' => 'Auteur Test',
                'domain_id' => $otherInactiveDomain->id,
                'publisher_id' => $linkedPublisher->id,
                'license_id' => $linkedLicense->id,
                'published_year' => 2024,
                'description' => 'Description corrigée.',
            ])
            ->assertRedirect(route('admin.documents.edit', $document))
            ->assertSessionHasErrors('domain_id');

        // Keeping the currently linked deactivated references passes validation and approves
        $this->actingAs($admin, 'admin')
            ->put(route('admin.documents.update', $document), [
                'title' => 'Document Ancien Référentiel Validé',
                'author' => 'Auteur Test',
                'domain_id' => $linkedDomain->id,
                'publisher_id' => $linkedPublisher->id,
                'license_id' => $linkedLicense->id,
                'published_year' => 2024,
                'description' => 'Description corrigée et approuvée.',
                'approve_after_save' => '1',
            ])
            ->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame('Document Ancien Référentiel Validé', $document->title);
        $this->assertSame($linkedDomain->id, $document->domain_id);
        $this->assertSame($linkedPublisher->id, $document->publisher_id);
        $this->assertSame($linkedLicense->id, $document->license_id);
        $this->assertSame(DocumentStatus::Approved, $document->status);
    }

    public function test_admin_updating_already_approved_document_with_approve_after_save_updates_metadata_without_duplicate_notification(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $domain = Domain::factory()->create();
        $publisher = Publisher::factory()->create();
        $license = License::factory()->create();

        $document = Document::factory()->approved()->for($author)->create([
            'title' => 'Document Déjà Publié',
            'domain_id' => $domain->id,
            'publisher_id' => $publisher->id,
            'license_id' => $license->id,
        ]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.documents.update', $document), [
                'title' => 'Document Déjà Publié — Corrigé',
                'author' => $document->author,
                'domain_id' => $domain->id,
                'publisher_id' => $publisher->id,
                'license_id' => $license->id,
                'published_year' => $document->published_year,
                'description' => 'Coquille corrigée.',
                'approve_after_save' => '1',
            ])
            ->assertRedirect(route('admin.documents.show', $document));

        $document->refresh();
        $this->assertSame('Document Déjà Publié — Corrigé', $document->title);
        $this->assertSame(DocumentStatus::Approved, $document->status);
        $this->assertSame(0, $author->notifications()->count());
    }
}

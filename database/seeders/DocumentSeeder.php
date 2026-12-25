<?php

namespace Database\Seeders;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use App\Models\ReadingHistory;
use App\Models\Review;
use App\Models\User;
use App\Notifications\DocumentModeratedNotification;
use App\Notifications\DocumentSubmittedNotification;
use App\Notifications\NewReviewNotification;
use App\Support\SamplePdfGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Notifications\Notification;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $pdfPath = SamplePdfGenerator::ensureDemoPdf();
        $demoUser = User::where('username', 'lecteur_demo')->firstOrFail();
        $adminUser = User::where('username', 'admin')->firstOrFail();
        $admin2User = User::where('username', 'admin2')->firstOrFail();

        $domains = Domain::pluck('id', 'slug');
        $publishers = Publisher::pluck('id', 'slug');
        $licenses = License::pluck('id', 'code');
        $now = now();

        $documentsData = [
            // 4 documents approuvés (visibles dans le catalogue public)
            [
                'key' => 'laravel',
                'user_id' => $demoUser->id,
                'domain_id' => $domains['informatique'],
                'publisher_id' => $publishers['eyrolles'],
                'license_id' => $licenses['CC-BY-4.0'],
                'title' => 'Architecture Web Moderne avec Laravel 13',
                'author' => 'Karim Benali',
                'published_year' => 2026,
                'description' => 'Un guide pratique et approfondi pour concevoir des applications web robustes avec Laravel : architecture propre, modération, sécurité des fichiers privés et déploiement sur hébergement mutualisé.',
                'page_count' => 6,
                'views_count' => 142,
                'status' => DocumentStatus::Approved,
                'moderation_note' => null,
                'moderated_by' => $adminUser->id,
                'moderated_at' => $now->copy()->subDays(10),
            ],
            [
                'key' => 'design-systems',
                'user_id' => $adminUser->id,
                'domain_id' => $domains['design'],
                'publisher_id' => $publishers['dunod'],
                'license_id' => $licenses['CC-BY-SA-4.0'],
                'title' => 'Design Systems : De la Théorie à la Production',
                'author' => 'Claire Moreau',
                'published_year' => 2025,
                'description' => 'Comment bâtir un langage visuel cohérent, accessible et maintenable entre designers et développeurs avec Tailwind CSS et des composants réutilisables.',
                'page_count' => 6,
                'views_count' => 98,
                'status' => DocumentStatus::Approved,
                'moderation_note' => null,
                'moderated_by' => $adminUser->id,
                'moderated_at' => $now->copy()->subDays(8),
            ],
            [
                'key' => 'dakar-2084',
                'user_id' => $demoUser->id,
                'domain_id' => $domains['fiction'],
                'publisher_id' => $publishers['gallimard'],
                'license_id' => $licenses['CC0-1.0'],
                'title' => 'Les Chroniques de Dakar 2084',
                'author' => 'Cheikh Anta Fall',
                'published_year' => 2025,
                'description' => 'Un roman d\'anticipation lumineux où une jeune archiviste découvre une bibliothèque numérique libre cachée sous la corniche ouest, gardienne de la mémoire du continent.',
                'page_count' => 6,
                'views_count' => 129,
                'status' => DocumentStatus::Approved,
                'moderation_note' => null,
                'moderated_by' => $admin2User->id,
                'moderated_at' => $now->copy()->subDays(6),
            ],
            [
                'key' => 'ia-sciences',
                'user_id' => $admin2User->id,
                'domain_id' => $domains['sciences'],
                'publisher_id' => $publishers['mit-press'],
                'license_id' => $licenses['GNU-FDL'],
                'title' => 'Intelligence Artificielle & Apprentissage Profond',
                'author' => 'Pr. Hélène Laurent',
                'published_year' => 2024,
                'description' => 'Fondements mathématiques et implémentations ouvertes des réseaux de neurones, transformers et modèles scientifiques, illustrés par des schémas pédagogiques.',
                'page_count' => 6,
                'views_count' => 87,
                'status' => DocumentStatus::Approved,
                'moderation_note' => null,
                'moderated_by' => $adminUser->id,
                'moderated_at' => $now->copy()->subDays(5),
            ],

            // 2 documents en attente de modération (pending)
            [
                'key' => 'economie-afrique',
                'user_id' => $demoUser->id,
                'domain_id' => $domains['economie'],
                'publisher_id' => $publishers['lharmattan'],
                'license_id' => $licenses['CC-BY-4.0'],
                'title' => 'Économie Numérique et Biens Communs en Afrique',
                'author' => 'Dr. Ousmane Diop',
                'published_year' => 2026,
                'description' => 'Analyse stratégique de la transformation digitale, des infrastructures ouvertes et des communs numériques éducatifs.',
                'page_count' => 6,
                'views_count' => 12,
                'status' => DocumentStatus::Pending,
                'moderation_note' => null,
                'moderated_by' => null,
                'moderated_at' => null,
            ],
            [
                'key' => 'histoire-bibliotheques',
                'user_id' => $demoUser->id,
                'domain_id' => $domains['histoire'],
                'publisher_id' => $publishers['presses-universitaires-de-lyon'],
                'license_id' => $licenses['PUBLIC-DOMAIN'],
                'title' => 'Histoire des Grandes Bibliothèques du Monde',
                'author' => 'Jean-Baptiste Rocher',
                'published_year' => 2023,
                'description' => 'D\'Alexandrie et Tombouctou jusqu\'aux portails open-access contemporains : comment l\'humanité a préservé et transmis le savoir.',
                'page_count' => 6,
                'views_count' => 8,
                'status' => DocumentStatus::Pending,
                'moderation_note' => null,
                'moderated_by' => null,
                'moderated_at' => null,
            ],

            // 1 document avec modifications demandées (changes_requested)
            [
                'key' => 'droit-licences',
                'user_id' => $demoUser->id,
                'domain_id' => $domains['droit'],
                'publisher_id' => $publishers['cnrs-editions'],
                'license_id' => $licenses['CC-BY-SA-4.0'],
                'title' => 'Droit d\'Auteur et Licences Libres en Pratique',
                'author' => 'Me Julien Marchand',
                'published_year' => 2024,
                'description' => 'Manuel pratique sur la propriété intellectuelle, le domaine public et le partage légal de ressources pédagogiques.',
                'page_count' => 6,
                'views_count' => 19,
                'status' => DocumentStatus::ChangesRequested,
                'moderation_note' => 'Merci de compléter la bibliographie en fin de résumé et de confirmer l\'année exacte de l\'édition révisée avant publication.',
                'moderated_by' => $adminUser->id,
                'moderated_at' => $now->copy()->subDays(2),
            ],

            // 1 document rejeté (rejected)
            [
                'key' => 'ethique-rejet',
                'user_id' => $demoUser->id,
                'domain_id' => $domains['philosophie'],
                'publisher_id' => $publishers['atelier-philosophique'],
                'license_id' => $licenses['MIT'],
                'title' => 'Anthologie Complète d\'Essais Contemporains (Copie Scannée)',
                'author' => 'Collectif Éditorial',
                'published_year' => 2021,
                'description' => 'Compilation d\'essais philosophiques numérisés sans autorisation explicite de réutilisation libre.',
                'page_count' => 6,
                'views_count' => 5,
                'status' => DocumentStatus::Rejected,
                'moderation_note' => 'Document rejeté : l\'ouvrage comporte des extraits protégés par droit d\'auteur incompatibles avec la licence libre sélectionnée.',
                'moderated_by' => $adminUser->id,
                'moderated_at' => $now->copy()->subDay(),
            ],
        ];

        $seededDocs = [];

        foreach ($documentsData as $data) {
            $key = $data['key'];
            unset($data['key']);

            $seededDocs[$key] = Document::updateOrCreate(
                [
                    'title' => $data['title'],
                    'author' => $data['author'],
                ],
                array_merge($data, [
                    'pdf_path' => $pdfPath,
                    'cover_path' => null,
                ]),
            );
        }

        // Liste de lecture et favoris pour lecteur_demo (sans doublons)
        $demoUser->readingList()->syncWithoutDetaching([
            $seededDocs['laravel']->id,
            $seededDocs['design-systems']->id,
            $seededDocs['ia-sciences']->id,
        ]);

        $demoUser->favorites()->syncWithoutDetaching([
            $seededDocs['dakar-2084']->id,
            $seededDocs['laravel']->id,
        ]);

        // Historique de lecture réaliste pour lecteur_demo
        ReadingHistory::updateOrCreate(
            [
                'user_id' => $demoUser->id,
                'document_id' => $seededDocs['laravel']->id,
            ],
            [
                'current_page' => 3,
                'total_pages' => 6,
                'last_read_at' => $now->copy()->subHours(2),
            ],
        );

        ReadingHistory::updateOrCreate(
            [
                'user_id' => $demoUser->id,
                'document_id' => $seededDocs['dakar-2084']->id,
            ],
            [
                'current_page' => 5,
                'total_pages' => 6,
                'last_read_at' => $now->copy()->subDay(),
            ],
        );

        // Avis réalistes sur les documents approuvés
        $reviewOnLaravel = Review::updateOrCreate(
            [
                'user_id' => $adminUser->id,
                'document_id' => $seededDocs['laravel']->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Très clair sur la sécurisation des PDF privés et la modération. Indispensable !',
            ],
        );

        Review::updateOrCreate(
            [
                'user_id' => $admin2User->id,
                'document_id' => $seededDocs['laravel']->id,
            ],
            [
                'rating' => 4,
                'comment' => 'Excellents exemples concrets et démarche rigoureuse de bout en bout.',
            ],
        );

        Review::updateOrCreate(
            [
                'user_id' => $demoUser->id,
                'document_id' => $seededDocs['design-systems']->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Les chapitres sur les tokens de couleurs et la hiérarchie typographique sont brillants.',
            ],
        );

        Review::updateOrCreate(
            [
                'user_id' => $admin2User->id,
                'document_id' => $seededDocs['dakar-2084']->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Captivant du début à la fin, une plume poétique et visionnaire.',
            ],
        );

        Review::updateOrCreate(
            [
                'user_id' => $demoUser->id,
                'document_id' => $seededDocs['ia-sciences']->id,
            ],
            [
                'rating' => 4,
                'comment' => 'Rigueur académique remarquable tout en restant accessible.',
            ],
        );

        // Notifications initiales idempotentes pour admin & admin2 (documents pending)
        foreach ([$seededDocs['economie-afrique'], $seededDocs['histoire-bibliotheques']] as $pendingDoc) {
            $pendingDoc->loadMissing('user');
            $this->notifyOnce(
                $adminUser,
                new DocumentSubmittedNotification($pendingDoc, resubmitted: false),
                DocumentSubmittedNotification::TYPE_SUBMITTED,
                $pendingDoc->id,
            );
            $this->notifyOnce(
                $admin2User,
                new DocumentSubmittedNotification($pendingDoc, resubmitted: false),
                DocumentSubmittedNotification::TYPE_SUBMITTED,
                $pendingDoc->id,
            );
        }

        // Notifications initiales idempotentes pour lecteur_demo (modération + nouvel avis)
        $this->notifyOnce(
            $demoUser,
            new DocumentModeratedNotification($seededDocs['laravel']),
            DocumentModeratedNotification::TYPE,
            $seededDocs['laravel']->id,
        );
        $this->notifyOnce(
            $demoUser,
            new DocumentModeratedNotification($seededDocs['droit-licences']),
            DocumentModeratedNotification::TYPE,
            $seededDocs['droit-licences']->id,
        );
        $this->notifyOnce(
            $demoUser,
            new NewReviewNotification($seededDocs['laravel'], $reviewOnLaravel, $adminUser),
            NewReviewNotification::TYPE,
            $seededDocs['laravel']->id,
        );
    }

    private function notifyOnce(User $recipient, Notification $notification, string $type, int $documentId): void
    {
        $exists = $recipient->notifications()
            ->get()
            ->contains(fn ($existing): bool => ($existing->data['type'] ?? null) === $type
                && (int) ($existing->data['document_id'] ?? 0) === $documentId);

        if (! $exists) {
            $recipient->notify($notification);
        }
    }
}

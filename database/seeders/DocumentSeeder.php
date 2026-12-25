<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Domain;
use App\Models\User;
use App\Support\SamplePdfGenerator;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $pdfPath = SamplePdfGenerator::ensureDemoPdf();
        $demoUser = User::where('username', 'lecteur_demo')->firstOrFail();
        $adminUser = User::where('username', 'admin')->firstOrFail();
        $domains = Domain::pluck('id', 'slug');

        $documents = [
            [
                'user_id' => $demoUser->id,
                'domain_id' => $domains['informatique'],
                'title' => 'Architecture Web Moderne avec Laravel',
                'author' => 'Claire Moreau',
                'publisher' => 'Éditions Numériques Francophones',
                'published_year' => 2025,
                'description' => 'Un guide complet sur la conception d\'applications web robustes, maintenables et déployables sur hébergement mutualisé.',
                'page_count' => 3,
                'views_count' => 142,
            ],
            [
                'user_id' => $adminUser->id,
                'domain_id' => $domains['informatique'],
                'title' => 'Algorithmes et Structures de Données',
                'author' => 'Dr. Karim Benali',
                'publisher' => 'Presses Universitaires de Lyon',
                'published_year' => 2024,
                'description' => 'Cours illustré couvrant la complexité, les graphes, la programmation dynamique et les structures arborescentes.',
                'page_count' => 3,
                'views_count' => 98,
            ],
            [
                'user_id' => $demoUser->id,
                'domain_id' => $domains['sciences'],
                'title' => 'Introduction à l\'Astrophysique Contemporaine',
                'author' => 'Hélène Laurent',
                'publisher' => 'Institut des Sciences Appliquées',
                'published_year' => 2023,
                'description' => 'Des exoplanètes aux ondes gravitationnelles, une synthèse accessible des grandes découvertes astrophysiques récentes.',
                'page_count' => 3,
                'views_count' => 76,
            ],
            [
                'user_id' => $adminUser->id,
                'domain_id' => $domains['histoire'],
                'title' => 'Routes Commerciales et Savoirs en Méditerranée',
                'author' => 'Pr. Thomas Delacroix',
                'publisher' => 'Éditions du Patrimoine',
                'published_year' => 2022,
                'description' => 'Étude historique sur la circulation des manuscrits, des techniques et des idées du Xe au XVIe siècle.',
                'page_count' => 3,
                'views_count' => 64,
            ],
            [
                'user_id' => $demoUser->id,
                'domain_id' => $domains['economie'],
                'title' => 'Économie Numérique et Biens Communs',
                'author' => 'Amina Diop',
                'publisher' => 'Cahiers Économiques de Paris',
                'published_year' => 2024,
                'description' => 'Analyse des plateformes collaboratives, de la donnée ouverte et des modèles de financement durables.',
                'page_count' => 3,
                'views_count' => 115,
            ],
            [
                'user_id' => $adminUser->id,
                'domain_id' => $domains['droit'],
                'title' => 'Droit d\'Auteur et Licences Libres',
                'author' => 'Me Julien Marchand',
                'publisher' => 'Faculté de Droit et Sciences Politiques',
                'published_year' => 2023,
                'description' => 'Manuel pratique sur la propriété intellectuelle, le domaine public et le partage légal de ressources éducatives.',
                'page_count' => 3,
                'views_count' => 83,
            ],
            [
                'user_id' => $demoUser->id,
                'domain_id' => $domains['philosophie'],
                'title' => 'Éthique de la Technique et Société',
                'author' => 'Sophie Garnier',
                'publisher' => 'Atelier Philosophique',
                'published_year' => 2021,
                'description' => 'Réflexions contemporaines sur le progrès technique, l\'autonomie individuelle et la responsabilité collective.',
                'page_count' => 3,
                'views_count' => 54,
            ],
            [
                'user_id' => $adminUser->id,
                'domain_id' => $domains['fiction'],
                'title' => 'Les Chroniques de la Bibliothèque Suspendue',
                'author' => 'Lucas Vermeer',
                'publisher' => 'Maison des Lettres',
                'published_year' => 2025,
                'description' => 'Un roman d\'anticipation poétique autour d\'une cité où chaque livre préserve la mémoire vivante d\'un monde disparu.',
                'page_count' => 3,
                'views_count' => 129,
            ],
        ];

        foreach ($documents as $data) {
            Document::firstOrCreate(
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
    }
}

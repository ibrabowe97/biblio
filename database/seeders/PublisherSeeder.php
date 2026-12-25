<?php

namespace Database\Seeders;

use App\Enums\PublisherType;
use App\Models\Publisher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            ['name' => 'Eyrolles', 'type' => PublisherType::Edition],
            ['name' => 'Dunod', 'type' => PublisherType::Edition],
            ['name' => "O'Reilly", 'type' => PublisherType::Edition],
            ['name' => 'Gallimard', 'type' => PublisherType::Edition],
            ['name' => "L'Harmattan", 'type' => PublisherType::Edition],
            ['name' => 'MIT Press', 'type' => PublisherType::Edition],
            ['name' => 'CNRS Éditions', 'type' => PublisherType::Edition],
            ['name' => 'Éditions du Patrimoine', 'type' => PublisherType::Edition],
            ['name' => 'Maison des Lettres', 'type' => PublisherType::Edition],
            ['name' => 'Presses Universitaires de Lyon', 'type' => PublisherType::Etablissement],
            ['name' => 'Université Cheikh Anta Diop (UCAD)', 'type' => PublisherType::Etablissement],
            ['name' => 'Institut des Sciences Appliquées', 'type' => PublisherType::Etablissement],
            ['name' => 'Cahiers Économiques de Paris', 'type' => PublisherType::Organisation],
            ['name' => 'Atelier Philosophique', 'type' => PublisherType::Organisation],
        ];

        foreach ($publishers as $publisher) {
            Publisher::updateOrCreate(
                ['slug' => Str::slug($publisher['name'])],
                [
                    'name' => $publisher['name'],
                    'type' => $publisher['type'],
                    'is_active' => true,
                ],
            );
        }
    }
}

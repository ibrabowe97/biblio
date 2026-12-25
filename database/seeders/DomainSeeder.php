<?php

namespace Database\Seeders;

use App\Models\Domain;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DomainSeeder extends Seeder
{
    public function run(): void
    {
        $domains = [
            'Informatique',
            'Sciences',
            'Économie',
            'Fiction',
            'Histoire',
            'Design',
            'Droit',
            'Philosophie',
            'Médecine',
            'Sociologie',
            'Mathématiques',
            'Littérature',
            'Environnement',
            'Architecture',
        ];

        foreach ($domains as $name) {
            Domain::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ],
            );
        }
    }
}

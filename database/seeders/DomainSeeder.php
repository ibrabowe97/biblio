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
            'Fiction',
            'Sciences',
            'Histoire',
            'Économie',
            'Droit',
            'Philosophie',
        ];

        foreach ($domains as $name) {
            Domain::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }
    }
}

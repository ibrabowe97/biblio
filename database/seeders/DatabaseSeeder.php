<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DomainSeeder::class,
            PublisherSeeder::class,
            LicenseSeeder::class,
            UserSeeder::class,
            DocumentSeeder::class,
        ]);
    }
}

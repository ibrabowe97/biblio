<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'lecteur_demo'],
            [
                'name' => 'Lecteur Démo',
                'email' => 'lecteur@bibliohub.local',
                'password' => Hash::make('password'),
                'bio' => 'Passionné de lecture numérique, de sciences et d\'architecture logicielle.',
                'role' => 'user',
            ],
        );

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrateur BiblioHub',
                'email' => 'admin@bibliohub.local',
                'password' => Hash::make('password'),
                'bio' => 'Équipe de modération et de curation de la bibliothèque BiblioHub.',
                'role' => 'admin',
            ],
        );
    }
}

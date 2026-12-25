<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $passwordHash = Hash::make('password');

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrateur BiblioHub',
                'email' => 'admin@bibliohub.local',
                'email_verified_at' => $now,
                'password' => $passwordHash,
                'bio' => 'Responsable principal de la modération et de la curation de BiblioHub.',
                'terms_accepted_at' => $now,
                'terms_version' => User::CURRENT_TERMS_VERSION,
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'status_reason' => null,
                'suspended_at' => null,
                'archived_at' => null,
            ],
        );

        User::updateOrCreate(
            ['username' => 'admin2'],
            [
                'name' => 'Aminata Sow (Modération)',
                'email' => 'admin2@bibliohub.local',
                'email_verified_at' => $now,
                'password' => $passwordHash,
                'bio' => 'Modératrice éditoriale chargée de la conformité des licences libres.',
                'terms_accepted_at' => $now,
                'terms_version' => User::CURRENT_TERMS_VERSION,
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'status_reason' => null,
                'suspended_at' => null,
                'archived_at' => null,
            ],
        );

        User::updateOrCreate(
            ['username' => 'lecteur_demo'],
            [
                'name' => 'Lecteur Démo',
                'email' => 'lecteur@bibliohub.local',
                'email_verified_at' => $now,
                'password' => $passwordHash,
                'bio' => 'Passionné de lecture numérique, de sciences et d\'architecture logicielle.',
                'terms_accepted_at' => $now,
                'terms_version' => User::CURRENT_TERMS_VERSION,
                'role' => UserRole::Client,
                'status' => UserStatus::Active,
                'status_reason' => null,
                'suspended_at' => null,
                'archived_at' => null,
            ],
        );

        User::updateOrCreate(
            ['username' => 'nouveau_lecteur'],
            [
                'name' => 'Nouveau Lecteur',
                'email' => null,
                'email_verified_at' => null,
                'password' => $passwordHash,
                'bio' => 'Compte fraîchement inscrit sans e-mail vérifié ni CGU acceptées.',
                'terms_accepted_at' => null,
                'terms_version' => null,
                'role' => UserRole::Client,
                'status' => UserStatus::Active,
                'status_reason' => null,
                'suspended_at' => null,
                'archived_at' => null,
            ],
        );

        User::updateOrCreate(
            ['username' => 'lecteur_suspendu'],
            [
                'name' => 'Compte Suspendu',
                'email' => 'suspendu@bibliohub.local',
                'email_verified_at' => $now,
                'password' => $passwordHash,
                'bio' => 'Compte de démonstration suspendu par la modération.',
                'terms_accepted_at' => $now,
                'terms_version' => User::CURRENT_TERMS_VERSION,
                'role' => UserRole::Client,
                'status' => UserStatus::Suspended,
                'status_reason' => 'Dépôts répétés d\'ouvrages protégés par droit d\'auteur sans licence libre valide.',
                'suspended_at' => $now->copy()->subDays(3),
                'archived_at' => null,
            ],
        );
    }
}

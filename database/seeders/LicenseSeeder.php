<?php

namespace Database\Seeders;

use App\Models\License;
use Illuminate\Database\Seeder;

class LicenseSeeder extends Seeder
{
    public function run(): void
    {
        $licenses = [
            [
                'code' => 'CC-BY-4.0',
                'name' => 'Creative Commons Attribution 4.0',
                'url' => 'https://creativecommons.org/licenses/by/4.0/deed.fr',
                'description' => 'Partage et adaptation autorisés pour tout usage, y compris commercial, à condition de créditer l\'auteur original.',
            ],
            [
                'code' => 'CC-BY-SA-4.0',
                'name' => 'Creative Commons Attribution - Partage dans les Mêmes Conditions 4.0',
                'url' => 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr',
                'description' => 'Partage et adaptation autorisés avec attribution et redistribution sous une licence identique.',
            ],
            [
                'code' => 'CC0-1.0',
                'name' => 'Creative Commons Zero 1.0 (Transfert dans le Domaine Public)',
                'url' => 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr',
                'description' => 'L\'auteur renonce à ses droits patrimoniaux dans la limite autorisée par la loi, sans restriction d\'usage.',
            ],
            [
                'code' => 'MIT',
                'name' => 'Licence MIT',
                'url' => 'https://opensource.org/license/mit',
                'description' => 'Licence libre permissive autorisant l\'utilisation, la copie, la modification et la redistribution avec mention de la licence.',
            ],
            [
                'code' => 'GNU-FDL',
                'name' => 'GNU Free Documentation License 1.3',
                'url' => 'https://www.gnu.org/licenses/fdl-1.3.html',
                'description' => 'Licence libre copyleft conçue pour les manuels, ouvrages techniques et ressources pédagogiques.',
            ],
            [
                'code' => 'PUBLIC-DOMAIN',
                'name' => 'Domaine Public',
                'url' => 'https://creativecommons.org/publicdomain/mark/1.0/deed.fr',
                'description' => 'Œuvre libre de droits patrimoniaux connus, librement consultable, copiable et réutilisable par tous.',
            ],
        ];

        foreach ($licenses as $license) {
            License::updateOrCreate(
                ['code' => $license['code']],
                [
                    'name' => $license['name'],
                    'url' => $license['url'],
                    'description' => $license['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}

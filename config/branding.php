<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identité de marque (Brand & Logo)
    |--------------------------------------------------------------------------
    |
    | Valeurs par défaut de l'identité visuelle de la plateforme.
    | Centralisées ici afin de pouvoir être surchargées ultérieurement
    | depuis les paramètres du Back-Office (nom de marque, slogan, logo).
    |
    */

    'name' => env('BRAND_NAME', 'BiblioHub'),

    'tagline' => env('BRAND_TAGLINE', 'Bibliothèque numérique ouverte'),

    'sidebar_tagline' => env('BRAND_SIDEBAR_TAGLINE', 'BIBLIOTHÈQUE NUMÉRIQUE'),

    'admin_tagline' => env('BRAND_ADMIN_TAGLINE', 'BACK-OFFICE'),

    // Chemin relatif sur le disque "public" (ex: "branding/logo.png") ou URL absolue.
    // Lorsqu'il est null, l'icône par défaut est affichée.
    'logo_path' => env('BRAND_LOGO_PATH'),

    'logo_icon' => env('BRAND_LOGO_ICON', 'book-open'),
];

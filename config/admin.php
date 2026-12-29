<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Routage du Back-Office
    |--------------------------------------------------------------------------
    |
    | Le Back-Office peut être servi selon deux modes :
    |
    | - "prefix"    : préfixe d'URL classique ("admin" => /admin/...)
    | - "subdomain" : sous-domaine dédié (ex. admin.localhost)
    |
    | Le Portail d'administration et toutes les routes admin.* suivent le
    | mode configuré ; les vues et redirections ne référencent que les
    | noms de routes admin.*.
    |
    */

    'routing' => [
        'mode' => env('ADMIN_ROUTING_MODE', 'prefix'),

        'prefix' => env('ADMIN_PREFIX', 'admin'),

        // Domaine dédié utilisé en mode "subdomain" (ex. admin.localhost).
        'domain' => env('ADMIN_DOMAIN'),
    ],
];

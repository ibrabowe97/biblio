<?php

namespace App\Enums;

enum PublisherType: string
{
    case Edition = 'edition';
    case Etablissement = 'etablissement';
    case Organisation = 'organisation';

    public function label(): string
    {
        return match ($this) {
            self::Edition => "Maison d'édition",
            self::Etablissement => 'Établissement',
            self::Organisation => 'Organisation',
        };
    }
}

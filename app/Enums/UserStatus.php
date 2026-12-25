<?php

namespace App\Enums;

enum UserStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Actif',
            self::Suspended => 'Suspendu',
            self::Archived => 'Archivé',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Active => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::Suspended => 'bg-amber-100 text-amber-800 border-amber-200',
            self::Archived => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}

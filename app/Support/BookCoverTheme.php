<?php

namespace App\Support;

use App\Models\Document;
use Illuminate\Support\Str;

class BookCoverTheme
{
    /**
     * @var array<string, array{bg: string, text: string, sub: string, rule: string, ivory: bool}>
     */
    private const EDITORIAL_PALETTES = [
        'navy' => [
            'bg' => '#1E3A5F',
            'text' => '#F8FAFC',
            'sub' => 'rgba(248, 250, 252, 0.72)',
            'rule' => 'rgba(248, 250, 252, 0.22)',
            'ivory' => false,
        ],
        'forest' => [
            'bg' => '#1F3A32',
            'text' => '#F8FAFC',
            'sub' => 'rgba(248, 250, 252, 0.72)',
            'rule' => 'rgba(248, 250, 252, 0.22)',
            'ivory' => false,
        ],
        'terracotta' => [
            'bg' => '#8B4533',
            'text' => '#FAF8F5',
            'sub' => 'rgba(250, 248, 245, 0.76)',
            'rule' => 'rgba(250, 248, 245, 0.24)',
            'ivory' => false,
        ],
        'charcoal' => [
            'bg' => '#26292E',
            'text' => '#F8FAFC',
            'sub' => 'rgba(248, 250, 252, 0.70)',
            'rule' => 'rgba(248, 250, 252, 0.22)',
            'ivory' => false,
        ],
        'ivory' => [
            'bg' => '#F2EDE2',
            'text' => '#111827',
            'sub' => '#525866',
            'rule' => 'rgba(17, 24, 39, 0.14)',
            'ivory' => true,
        ],
        'steel' => [
            'bg' => '#2B3A4A',
            'text' => '#F8FAFC',
            'sub' => 'rgba(248, 250, 252, 0.72)',
            'rule' => 'rgba(248, 250, 252, 0.22)',
            'ivory' => false,
        ],
    ];

    /**
     * @var array<string, string>
     */
    private const EDITORIAL_DOMAIN_MAP = [
        'informatique' => 'navy',
        'sciences' => 'forest',
        'environnement' => 'forest',
        'economie' => 'terracotta',
        'histoire' => 'terracotta',
        'droit' => 'charcoal',
        'architecture' => 'charcoal',
        'philosophie' => 'charcoal',
        'litterature' => 'ivory',
        'fiction' => 'ivory',
        'design' => 'ivory',
        'mathematiques' => 'steel',
        'medecine' => 'steel',
        'sociologie' => 'steel',
    ];

    /**
     * @return array{bg: string, text: string, sub: string, rule: string, ivory: bool}
     */
    public static function editorialPaletteForDocument(Document $document): array
    {
        $slug = $document->domain?->slug
            ?? Str::slug((string) ($document->domain?->name ?? ''));

        if ($slug !== '' && isset(self::EDITORIAL_DOMAIN_MAP[$slug])) {
            return self::EDITORIAL_PALETTES[self::EDITORIAL_DOMAIN_MAP[$slug]];
        }

        $keys = array_keys(self::EDITORIAL_PALETTES);
        $index = abs(crc32($slug !== '' ? $slug : (string) $document->id)) % count($keys);

        return self::EDITORIAL_PALETTES[$keys[$index]];
    }
}

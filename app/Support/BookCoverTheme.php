<?php

namespace App\Support;

use App\Models\Document;
use Illuminate\Support\Str;

class BookCoverTheme
{
    /**
     * @var array<string, array{gradient: string, accent: string, badge: string}>
     */
    private const THEMES = [
        'indigo' => [
            'gradient' => 'from-indigo-600 via-indigo-700 to-slate-900',
            'accent' => '#A5B4FC',
            'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70',
        ],
        'emerald' => [
            'gradient' => 'from-emerald-600 via-teal-700 to-slate-900',
            'accent' => '#6EE7B7',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
        ],
        'amber' => [
            'gradient' => 'from-amber-500 via-orange-600 to-stone-900',
            'accent' => '#FDE68A',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200/70',
        ],
        'rose' => [
            'gradient' => 'from-rose-600 via-pink-700 to-slate-900',
            'accent' => '#FDA4AF',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200/70',
        ],
        'sky' => [
            'gradient' => 'from-sky-600 via-blue-700 to-slate-900',
            'accent' => '#7DD3FC',
            'badge' => 'bg-sky-50 text-sky-700 border-sky-200/70',
        ],
        'violet' => [
            'gradient' => 'from-violet-600 via-purple-700 to-slate-900',
            'accent' => '#C4B5FD',
            'badge' => 'bg-violet-50 text-violet-700 border-violet-200/70',
        ],
        'slate' => [
            'gradient' => 'from-slate-700 via-slate-800 to-slate-950',
            'accent' => '#CBD5E1',
            'badge' => 'bg-orange-50 text-orange-700 border-orange-200/70',
        ],
    ];

    /**
     * @var array<string, string>
     */
    private const DOMAIN_MAP = [
        'informatique' => 'indigo',
        'sciences' => 'emerald',
        'environnement' => 'emerald',
        'economie' => 'amber',
        'droit' => 'amber',
        'fiction' => 'rose',
        'litterature' => 'rose',
        'mathematiques' => 'sky',
        'medecine' => 'sky',
        'design' => 'violet',
        'philosophie' => 'violet',
        'histoire' => 'slate',
        'sociologie' => 'slate',
        'architecture' => 'slate',
    ];

    /**
     * @return array{gradient: string, accent: string, badge: string}
     */
    public static function forDocument(Document $document): array
    {
        $slug = $document->domain?->slug
            ?? Str::slug((string) ($document->domain?->name ?? ''));

        if ($slug !== '' && isset(self::DOMAIN_MAP[$slug])) {
            return self::THEMES[self::DOMAIN_MAP[$slug]];
        }

        $keys = array_keys(self::THEMES);
        $index = abs(crc32($slug !== '' ? $slug : (string) $document->id)) % count($keys);

        return self::THEMES[$keys[$index]];
    }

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

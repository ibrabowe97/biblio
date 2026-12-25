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
}

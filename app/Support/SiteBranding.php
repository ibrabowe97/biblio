<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Single source of truth for brand identity (name, taglines, logo).
 *
 * Currently backed by config/branding.php and designed as the seam where
 * Back-Office site settings can later override values without modifying views.
 */
class SiteBranding
{
    public function __construct(
        private readonly string $name,
        private readonly string $tagline,
        private readonly string $sidebarTagline,
        private readonly string $adminTagline,
        private readonly ?string $logoPath,
        private readonly string $logoIcon,
    ) {}

    public static function current(): self
    {
        $name = trim((string) config('branding.name', 'BiblioHub'));
        $tagline = trim((string) config('branding.tagline', 'Bibliothèque numérique ouverte'));
        $sidebarTagline = trim((string) config('branding.sidebar_tagline', 'BIBLIOTHÈQUE NUMÉRIQUE'));
        $adminTagline = trim((string) config('branding.admin_tagline', 'BACK-OFFICE'));
        $rawLogoPath = config('branding.logo_path');
        $logoPath = is_string($rawLogoPath) && trim($rawLogoPath) !== '' ? trim($rawLogoPath) : null;
        $logoIcon = trim((string) config('branding.logo_icon', 'book-open'));

        return new self(
            name: $name !== '' ? $name : 'BiblioHub',
            tagline: $tagline !== '' ? $tagline : 'Bibliothèque numérique ouverte',
            sidebarTagline: $sidebarTagline !== '' ? $sidebarTagline : 'BIBLIOTHÈQUE NUMÉRIQUE',
            adminTagline: $adminTagline !== '' ? $adminTagline : 'BACK-OFFICE',
            logoPath: $logoPath,
            logoIcon: $logoIcon !== '' ? $logoIcon : 'book-open',
        );
    }

    public function name(): string
    {
        return $this->name;
    }

    public function tagline(): string
    {
        return $this->tagline;
    }

    public function sidebarTagline(): string
    {
        return $this->sidebarTagline;
    }

    public function adminTagline(): string
    {
        return $this->adminTagline;
    }

    public function logoIcon(): string
    {
        return $this->logoIcon;
    }

    public function logoAlt(): string
    {
        return $this->name;
    }

    public function hasCustomLogo(): bool
    {
        return $this->logoPath !== null;
    }

    public function logoUrl(): ?string
    {
        if ($this->logoPath === null) {
            return null;
        }

        if (Str::startsWith($this->logoPath, ['http://', 'https://', '/'])) {
            return $this->logoPath;
        }

        return Storage::disk('public')->url($this->logoPath);
    }
}

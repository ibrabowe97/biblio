<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case Pending = 'pending';
    case ChangesRequested = 'changes_requested';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'En attente',
            self::ChangesRequested => 'Modifications demandées',
            self::Approved => 'Approuvé',
            self::Rejected => 'Rejeté',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800 border-amber-200',
            self::ChangesRequested => 'bg-orange-100 text-orange-800 border-orange-200',
            self::Approved => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::Rejected => 'bg-rose-100 text-rose-800 border-rose-200',
        };
    }

    public function isPublic(): bool
    {
        return $this === self::Approved;
    }

    public function canAuthorEdit(): bool
    {
        return in_array($this, [self::Pending, self::ChangesRequested], true);
    }

    public function canTransitionTo(self $target): bool
    {
        return match ($this) {
            self::Pending => in_array($target, [
                self::Pending,
                self::Approved,
                self::Rejected,
                self::ChangesRequested,
            ], true),
            self::ChangesRequested => in_array($target, [
                self::Pending,
                self::Approved,
                self::Rejected,
            ], true),
            self::Approved => in_array($target, [
                self::ChangesRequested,
                self::Rejected,
            ], true),
            self::Rejected => in_array($target, [
                self::Pending,
                self::ChangesRequested,
                self::Approved,
            ], true),
        };
    }
}

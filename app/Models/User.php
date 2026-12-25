<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Notifications\AccountStatusChangedNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'username',
    'email',
    'email_verified_at',
    'password',
    'bio',
    'terms_accepted_at',
    'terms_version',
    'role',
    'status',
    'status_reason',
    'suspended_at',
    'archived_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const CURRENT_TERMS_VERSION = '2026-01';

    protected static function booted(): void
    {
        static::deleting(function (self $user): void {
            $user->documents()->get()->each->delete();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'status' => UserStatus::class,
            'email_verified_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'suspended_at' => 'datetime',
            'archived_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function normalizeEmail(?string $email): ?string
    {
        $trimmed = $email !== null ? trim($email) : '';

        return $trimmed !== '' ? mb_strtolower($trimmed) : null;
    }

    public function updateAdminIdentity(string $name, string $username, ?string $email, ?string $password = null): void
    {
        $normalizedEmail = self::normalizeEmail($email);

        $data = [
            'name' => trim($name),
            'username' => trim($username),
            'email' => $normalizedEmail,
        ];

        if ($normalizedEmail === null) {
            $data['email_verified_at'] = null;
        } elseif ($this->email_verified_at === null) {
            $data['email_verified_at'] = now();
        }

        if ($password !== null && $password !== '') {
            $data['password'] = $password;
        }

        $this->update($data);
    }

    public function suspend(string $reason): void
    {
        $trimmedReason = trim($reason);

        $this->update([
            'status' => UserStatus::Suspended,
            'status_reason' => $trimmedReason,
            'suspended_at' => now(),
        ]);

        $this->notify(new AccountStatusChangedNotification(UserStatus::Suspended, $trimmedReason));
    }

    public function reactivate(): void
    {
        $this->update([
            'status' => UserStatus::Active,
            'status_reason' => null,
            'suspended_at' => null,
            'archived_at' => null,
        ]);

        $this->notify(new AccountStatusChangedNotification(UserStatus::Active));
    }

    public function archive(string $reason): void
    {
        $trimmedReason = trim($reason);

        $this->update([
            'status' => UserStatus::Archived,
            'status_reason' => $trimmedReason,
            'archived_at' => now(),
        ]);

        $this->notify(new AccountStatusChangedNotification(UserStatus::Archived, $trimmedReason));
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    public function isSuspended(): bool
    {
        return $this->status === UserStatus::Suspended;
    }

    public function isArchived(): bool
    {
        return $this->status === UserStatus::Archived;
    }

    public function hasAcceptedCurrentTerms(): bool
    {
        return $this->terms_accepted_at !== null
            && $this->terms_version === self::CURRENT_TERMS_VERSION;
    }

    public function canPublishDocuments(): bool
    {
        return $this->isActive()
            && filled($this->email)
            && $this->hasVerifiedEmail()
            && $this->hasAcceptedCurrentTerms();
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', UserStatus::Active->value);
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('role', UserRole::Admin->value);
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeClients(Builder $query): Builder
    {
        return $query->where('role', UserRole::Client->value);
    }

    /**
     * @return HasMany<Document, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * @return BelongsToMany<Document, $this>
     */
    public function readingList(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'reading_lists')->withTimestamps();
    }

    /**
     * @return BelongsToMany<Document, $this>
     */
    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'favorites')->withTimestamps();
    }

    /**
     * @return HasMany<ReadingHistory, $this>
     */
    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}

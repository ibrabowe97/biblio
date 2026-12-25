<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

#[Fillable([
    'user_id',
    'domain_id',
    'publisher_id',
    'license_id',
    'title',
    'author',
    'published_year',
    'description',
    'cover_path',
    'pdf_path',
    'page_count',
    'views_count',
    'status',
    'moderation_note',
    'moderated_by',
    'moderated_at',
])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (self $document): void {
            self::deleteStoredFileIfUnused('local', 'pdf_path', $document->pdf_path);
            self::deleteStoredFileIfUnused('public', 'cover_path', $document->cover_path);
        });
    }

    public static function deleteStoredFileIfUnused(
        string $disk,
        string $column,
        ?string $path,
        ?int $ignoreDocumentId = null,
    ): void {
        if (! $path) {
            return;
        }

        $isStillReferenced = self::query()
            ->where($column, $path)
            ->when($ignoreDocumentId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreDocumentId))
            ->exists();

        if (! $isStillReferenced) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'page_count' => 'integer',
            'views_count' => 'integer',
            'status' => DocumentStatus::class,
            'moderated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Domain, $this>
     */
    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    /**
     * @return BelongsTo<Publisher, $this>
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    /**
     * @return BelongsTo<License, $this>
     */
    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function readingListUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reading_lists')->withTimestamps();
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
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

    public function averageRating(): float
    {
        $average = $this->getAttribute('reviews_avg_rating') ?? $this->reviews()->avg('rating');

        if ($average === null) {
            return 0.0;
        }

        return round((float) $average, 1);
    }

    public function signedPdfUrl(): string
    {
        return URL::temporarySignedRoute(
            'documents.pdf',
            now()->addMinutes(30),
            ['document' => $this]
        );
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path
            ? Storage::disk('public')->url($this->cover_path)
            : null;
    }

    /**
     * @param  Builder<Document>  $query
     * @return Builder<Document>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', DocumentStatus::Approved->value);
    }

    /**
     * @param  Builder<Document>  $query
     * @return Builder<Document>
     */
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if ($user === null) {
            return $query->approved();
        }

        if ($user->isAdmin() && $user->isActive()) {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($user): void {
            $sub->where('documents.status', DocumentStatus::Approved->value)
                ->orWhere('documents.user_id', $user->id);
        });
    }

    /**
     * @param  Builder<Document>  $query
     * @param  array<string, mixed>  $filters
     * @return Builder<Document>
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $builder, mixed $search): void {
                $term = trim((string) $search);

                if ($term === '') {
                    return;
                }

                $builder->where(function (Builder $sub) use ($term): void {
                    $sub->where('title', 'like', "%{$term}%")
                        ->orWhere('author', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($filters['domain'] ?? null, function (Builder $builder, mixed $domain): void {
                $builder->whereHas('domain', function (Builder $sub) use ($domain): void {
                    if (is_numeric($domain)) {
                        $sub->where('id', (int) $domain)->orWhere('slug', (string) $domain);
                    } else {
                        $sub->where('slug', (string) $domain);
                    }
                });
            })
            ->when($filters['publisher'] ?? null, function (Builder $builder, mixed $publisher): void {
                $builder->whereHas('publisher', function (Builder $sub) use ($publisher): void {
                    if (is_numeric($publisher)) {
                        $sub->where('id', (int) $publisher)->orWhere('slug', (string) $publisher);
                    } else {
                        $sub->where('slug', (string) $publisher);
                    }
                });
            })
            ->when($filters['license'] ?? null, function (Builder $builder, mixed $license): void {
                $builder->whereHas('license', function (Builder $sub) use ($license): void {
                    if (is_numeric($license)) {
                        $sub->where('id', (int) $license)->orWhere('code', (string) $license);
                    } else {
                        $sub->where('code', (string) $license);
                    }
                });
            })
            ->when($filters['year'] ?? null, fn (Builder $builder, mixed $year) => $builder->where('published_year', (int) $year));
    }
}

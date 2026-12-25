<?php

namespace App\Support;

use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ActiveReferences
{
    /**
     * @return array{
     *     domains: EloquentCollection<int, Domain>,
     *     publishers: EloquentCollection<int, Publisher>,
     *     licenses: EloquentCollection<int, License>
     * }
     */
    public static function activeLists(): array
    {
        return [
            'domains' => Domain::active()->orderBy('name')->get(),
            'publishers' => Publisher::active()->orderBy('name')->get(),
            'licenses' => License::active()->orderBy('name')->get(),
        ];
    }

    /**
     * @return array{
     *     domains: Collection<int, Domain>,
     *     publishers: Collection<int, Publisher>,
     *     licenses: Collection<int, License>
     * }
     */
    public static function forAdminEdit(Document $document): array
    {
        $document->loadMissing(['domain', 'publisher', 'license']);
        $lists = self::activeLists();

        return [
            'domains' => self::mergeCurrentReference($lists['domains'], $document->domain),
            'publishers' => self::mergeCurrentReference($lists['publishers'], $document->publisher),
            'licenses' => self::mergeCurrentReference($lists['licenses'], $document->license),
        ];
    }

    /**
     * @param  list<string>  $keys
     * @return array<string, ?string>
     */
    public static function sanitizeFilters(Request $request, array $keys): array
    {
        $sanitized = [];

        foreach ($keys as $key) {
            $value = $request->query($key);

            if (! is_scalar($value)) {
                $sanitized[$key] = null;

                continue;
            }

            $trimmed = trim((string) $value);
            $sanitized[$key] = $trimmed !== '' ? $trimmed : null;
        }

        return $sanitized;
    }

    /**
     * @param  Collection<int, Model>  $items
     */
    public static function resolveSelectedId(Collection $items, mixed $value, string $secondaryKey): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $stringValue = trim((string) $value);

        if ($stringValue === '') {
            return null;
        }

        $match = $items->first(
            fn (Model $item): bool => (string) $item->getKey() === $stringValue
                || (string) $item->getAttribute($secondaryKey) === $stringValue
        );

        return $match ? (string) $match->getKey() : null;
    }

    /**
     * @param  Builder<Document>|Relation<Document, Model, mixed>  $yearsDocumentQuery
     * @return array{
     *     filters: array<string, ?string>,
     *     selectedFilters: array{domain: ?string, publisher: ?string, license: ?string, year: ?string},
     *     domains: EloquentCollection<int, Domain>,
     *     publishers: EloquentCollection<int, Publisher>,
     *     licenses: EloquentCollection<int, License>,
     *     years: Collection<int, int>
     * }
     */
    public static function filterData(Request $request, Builder|Relation $yearsDocumentQuery): array
    {
        $filters = self::sanitizeFilters($request, ['q', 'domain', 'publisher', 'license', 'year']);
        $lists = self::activeLists();

        $years = (clone $yearsDocumentQuery)
            ->select('documents.published_year')
            ->distinct()
            ->orderByDesc('documents.published_year')
            ->pluck('documents.published_year');

        $selectedFilters = [
            'domain' => self::resolveSelectedId($lists['domains'], $filters['domain'], 'slug'),
            'publisher' => self::resolveSelectedId($lists['publishers'], $filters['publisher'], 'slug'),
            'license' => self::resolveSelectedId($lists['licenses'], $filters['license'], 'code'),
            'year' => $filters['year'] !== null && is_numeric($filters['year']) ? (string) (int) $filters['year'] : null,
        ];

        return [
            'filters' => $filters,
            'selectedFilters' => $selectedFilters,
            'domains' => $lists['domains'],
            'publishers' => $lists['publishers'],
            'licenses' => $lists['licenses'],
            'years' => $years,
        ];
    }

    /**
     * @template TModel of Model
     *
     * @param  Collection<int, TModel>  $items
     * @param  ?TModel  $current
     * @return Collection<int, TModel>
     */
    private static function mergeCurrentReference(Collection $items, ?Model $current): Collection
    {
        if ($current === null) {
            return $items;
        }

        return $items
            ->push($current)
            ->unique(fn (Model $item): mixed => $item->getKey())
            ->sortBy(fn (Model $item): string => mb_strtolower((string) $item->getAttribute('name')))
            ->values();
    }
}

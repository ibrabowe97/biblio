<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'domain', 'publisher', 'license', 'year']);

        $documents = Document::query()
            ->approved()
            ->with(['domain', 'publisher', 'license', 'user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $domains = Domain::active()->orderBy('name')->get();
        $publishers = Publisher::active()->orderBy('name')->get();
        $licenses = License::active()->orderBy('name')->get();
        $years = Document::query()
            ->approved()
            ->select('published_year')
            ->distinct()
            ->orderByDesc('published_year')
            ->pluck('published_year');

        $selectedFilters = [
            'domain' => $this->resolveSelectedId($domains, $filters['domain'] ?? null, 'slug'),
            'publisher' => $this->resolveSelectedId($publishers, $filters['publisher'] ?? null, 'slug'),
            'license' => $this->resolveSelectedId($licenses, $filters['license'] ?? null, 'code'),
            'year' => isset($filters['year']) && $filters['year'] !== '' ? (string) $filters['year'] : null,
        ];

        return view('catalog.index', compact(
            'documents',
            'domains',
            'publishers',
            'licenses',
            'years',
            'filters',
            'selectedFilters',
        ));
    }

    /**
     * @param  Collection<int, Model>  $items
     */
    private function resolveSelectedId($items, mixed $value, string $secondaryKey): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $stringValue = (string) $value;
        $match = $items->first(fn ($item) => (string) $item->getKey() === $stringValue || (string) $item->getAttribute($secondaryKey) === $stringValue);

        return $match ? (string) $match->getKey() : null;
    }
}

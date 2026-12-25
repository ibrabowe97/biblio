<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateReadingProgressRequest;
use App\Models\Document;
use App\Models\ReadingHistory;
use App\Support\ActiveReferences;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReadingHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $yearsQuery = Document::query()
            ->visibleTo($user)
            ->whereHas('readingHistories', fn ($query) => $query->where('user_id', $user->id));

        $filterData = ActiveReferences::filterData($request, $yearsQuery);

        $histories = $user
            ->readingHistories()
            ->whereHas('document', fn ($query) => $query->visibleTo($user)->filter($filterData['filters']))
            ->with(['document.domain', 'document.publisher', 'document.user'])
            ->orderByDesc('last_read_at')
            ->paginate(12)
            ->withQueryString();

        return view('history.index', [
            'histories' => $histories,
            ...$filterData,
        ]);
    }

    public function store(UpdateReadingProgressRequest $request, Document $document): JsonResponse
    {
        Gate::authorize('streamPdf', $document);

        $totalPages = max(1, $request->integer('total_pages'));
        $currentPage = min($totalPages, max(1, $request->integer('current_page')));

        $history = ReadingHistory::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'document_id' => $document->id,
            ],
            [
                'current_page' => $currentPage,
                'total_pages' => $totalPages,
                'last_read_at' => now(),
            ],
        );

        if ($document->page_count === null) {
            $document->update(['page_count' => $totalPages]);
        }

        return response()->json([
            'current_page' => $history->current_page,
            'total_pages' => $history->total_pages,
            'progress_percent' => $history->progress_percent,
            'last_read_at' => $history->last_read_at?->toIso8601String(),
        ]);
    }
}

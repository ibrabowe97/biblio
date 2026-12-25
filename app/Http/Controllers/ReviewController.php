<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Document;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Document $document): RedirectResponse
    {
        Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'document_id' => $document->id,
            ],
            [
                'rating' => $request->integer('rating'),
                'comment' => $request->filled('comment') ? $request->string('comment')->toString() : null,
            ],
        );

        return back()->with('status', 'Votre avis a bien été enregistré.');
    }
}

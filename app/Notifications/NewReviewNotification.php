<?php

namespace App\Notifications;

use App\Models\Document;
use App\Models\Review;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NewReviewNotification extends Notification
{
    public const TYPE = 'new_review';

    public function __construct(
        public readonly Document $document,
        public readonly Review $review,
        public readonly User $reviewer,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => self::TYPE,
            'title' => 'Nouvel avis sur votre document',
            'message' => sprintf(
                '%s a attribué %d/5 à votre document « %s ».',
                $this->reviewer->name,
                $this->review->rating,
                $this->document->title,
            ),
            'document_id' => $this->document->id,
            'rating' => $this->review->rating,
            'reviewer_name' => $this->reviewer->name,
            'url' => route('documents.show', $this->document),
        ];
    }
}

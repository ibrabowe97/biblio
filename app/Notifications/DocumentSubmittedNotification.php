<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Notifications\Notification;

class DocumentSubmittedNotification extends Notification
{
    public const TYPE_SUBMITTED = 'document_submitted';

    public const TYPE_RESUBMITTED = 'document_resubmitted';

    public function __construct(
        public readonly Document $document,
        public readonly bool $resubmitted = false,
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
        $submitterName = $this->document->user?->name ?? 'Un membre';

        return [
            'type' => $this->resubmitted ? self::TYPE_RESUBMITTED : self::TYPE_SUBMITTED,
            'title' => $this->resubmitted
                ? 'Document re-soumis pour modération'
                : 'Nouveau document soumis',
            'message' => $this->resubmitted
                ? sprintf('%s a modifié et re-soumis « %s » pour validation.', $submitterName, $this->document->title)
                : sprintf('%s a soumis un nouveau document : « %s ».', $submitterName, $this->document->title),
            'document_id' => $this->document->id,
            'url' => route('admin.documents.show', $this->document),
        ];
    }
}

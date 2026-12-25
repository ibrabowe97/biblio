<?php

namespace App\Notifications;

use App\Enums\DocumentStatus;
use App\Models\Document;
use Illuminate\Notifications\Notification;

class DocumentModeratedNotification extends Notification
{
    public const TYPE = 'document_moderated';

    public function __construct(
        public readonly Document $document,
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
        $title = match ($this->document->status) {
            DocumentStatus::Approved => 'Votre document a été approuvé',
            DocumentStatus::Rejected => 'Votre document a été rejeté',
            DocumentStatus::ChangesRequested => 'Modifications demandées sur votre document',
            DocumentStatus::Pending => 'Statut de votre document mis à jour',
        };

        $baseMessage = match ($this->document->status) {
            DocumentStatus::Approved => sprintf('Votre document « %s » est désormais publié dans le catalogue public.', $this->document->title),
            DocumentStatus::Rejected => sprintf('Votre document « %s » a été rejeté par la modération.', $this->document->title),
            DocumentStatus::ChangesRequested => sprintf('Des modifications sont demandées sur votre document « %s » avant validation.', $this->document->title),
            DocumentStatus::Pending => sprintf('Votre document « %s » est en attente de modération.', $this->document->title),
        };

        $message = filled($this->document->moderation_note)
            ? $baseMessage.' Note : '.$this->document->moderation_note
            : $baseMessage;

        $url = $this->document->status === DocumentStatus::ChangesRequested
            ? route('documents.edit', $this->document)
            : route('documents.show', $this->document);

        return [
            'type' => self::TYPE,
            'title' => $title,
            'message' => $message,
            'document_id' => $this->document->id,
            'status' => $this->document->status->value,
            'moderation_note' => $this->document->moderation_note,
            'url' => $url,
        ];
    }
}

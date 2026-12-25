<?php

namespace App\Notifications;

use App\Enums\UserStatus;
use Illuminate\Notifications\Notification;

class AccountStatusChangedNotification extends Notification
{
    public const TYPE = 'account_status_changed';

    public function __construct(
        public readonly UserStatus $status,
        public readonly ?string $reason = null,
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
        $title = match ($this->status) {
            UserStatus::Suspended => 'Votre compte a été suspendu',
            UserStatus::Active => 'Votre compte est actif',
            UserStatus::Archived => 'Votre compte a été archivé',
        };

        $baseMessage = match ($this->status) {
            UserStatus::Suspended => 'Votre compte BiblioHub a été suspendu par un administrateur.',
            UserStatus::Active => 'Votre compte BiblioHub a été réactivé par un administrateur.',
            UserStatus::Archived => 'Votre compte BiblioHub a été archivé par un administrateur.',
        };

        $message = filled($this->reason)
            ? $baseMessage.' Motif : '.$this->reason
            : $baseMessage;

        return [
            'type' => self::TYPE,
            'status' => $this->status->value,
            'reason' => $this->reason,
            'title' => $title,
            'message' => $message,
            'url' => route('profile.show'),
        ];
    }
}

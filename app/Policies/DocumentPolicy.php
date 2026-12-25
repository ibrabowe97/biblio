<?php

namespace App\Policies;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Document $document): bool
    {
        if ($document->status->isPublic()) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        return $document->user_id === $user->id
            || ($user->isAdmin() && $user->isActive());
    }

    public function streamPdf(?User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    public function create(User $user): bool
    {
        return $user->canPublishDocuments();
    }

    public function update(User $user, Document $document): bool
    {
        if ($user->isAdmin() && $user->isActive()) {
            return true;
        }

        return $document->user_id === $user->id
            && $user->isActive()
            && $document->status->canAuthorEdit();
    }

    public function delete(User $user, Document $document): bool
    {
        if ($user->isAdmin() && $user->isActive()) {
            return true;
        }

        return $document->user_id === $user->id && $user->isActive();
    }

    public function moderate(User $user, Document $document): bool
    {
        return $user->isAdmin() && $user->isActive();
    }

    public function review(User $user, Document $document): bool
    {
        return $user->isActive() && $document->status === DocumentStatus::Approved;
    }
}

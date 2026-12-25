<?php

namespace App\Http\Requests\Admin;

use App\Models\Publisher;

class UpdatePublisherRequest extends PublisherRequest
{
    protected function defaultIsActive(): bool
    {
        return false;
    }

    protected function ignorePublisherId(): ?int
    {
        /** @var Publisher $publisher */
        $publisher = $this->route('publisher');

        return $publisher->id;
    }
}

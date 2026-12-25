<?php

namespace App\Http\Requests\Admin;

class StorePublisherRequest extends PublisherRequest
{
    protected function defaultIsActive(): bool
    {
        return true;
    }

    protected function ignorePublisherId(): ?int
    {
        return null;
    }
}

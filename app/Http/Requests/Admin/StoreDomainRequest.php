<?php

namespace App\Http\Requests\Admin;

class StoreDomainRequest extends DomainRequest
{
    protected function defaultIsActive(): bool
    {
        return true;
    }

    protected function ignoreDomainId(): ?int
    {
        return null;
    }
}

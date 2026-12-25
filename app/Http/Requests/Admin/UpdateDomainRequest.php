<?php

namespace App\Http\Requests\Admin;

use App\Models\Domain;

class UpdateDomainRequest extends DomainRequest
{
    protected function defaultIsActive(): bool
    {
        return false;
    }

    protected function ignoreDomainId(): ?int
    {
        /** @var Domain $domain */
        $domain = $this->route('domain');

        return $domain->id;
    }
}

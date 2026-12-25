<?php

namespace App\Http\Requests\Admin;

class StoreLicenseRequest extends LicenseRequest
{
    protected function defaultIsActive(): bool
    {
        return true;
    }

    protected function ignoreLicenseId(): ?int
    {
        return null;
    }
}

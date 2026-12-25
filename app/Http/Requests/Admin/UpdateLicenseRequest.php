<?php

namespace App\Http\Requests\Admin;

use App\Models\License;

class UpdateLicenseRequest extends LicenseRequest
{
    protected function defaultIsActive(): bool
    {
        return false;
    }

    protected function ignoreLicenseId(): ?int
    {
        /** @var License $license */
        $license = $this->route('license');

        return $license->id;
    }
}

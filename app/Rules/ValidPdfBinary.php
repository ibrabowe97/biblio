<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ValidPdfBinary implements ValidationRule
{
    public const MAX_SIZE_KB = 51200;

    public const MAX_BYTES = self::MAX_SIZE_KB * 1024;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Le fichier fourni doit être un document PDF valide.');

            return;
        }

        $size = $value->getSize();

        if ($size === false || $size > self::MAX_BYTES) {
            $fail('Le fichier PDF ne doit pas dépasser 50 Mo.');

            return;
        }

        if ($value->getMimeType() !== 'application/pdf') {
            $fail('Le fichier doit être un véritable document au format PDF (application/pdf).');

            return;
        }

        $realPath = $value->getRealPath();

        if ($realPath === false || ! is_readable($realPath)) {
            $fail('Impossible de lire le fichier PDF transmis.');

            return;
        }

        $handle = @fopen($realPath, 'rb');

        if ($handle === false) {
            $fail('Impossible de vérifier la signature du fichier PDF.');

            return;
        }

        $signature = fread($handle, 5);
        fclose($handle);

        if ($signature !== '%PDF-') {
            $fail('Le contenu du fichier ne correspond pas à un document PDF valide.');
        }
    }
}

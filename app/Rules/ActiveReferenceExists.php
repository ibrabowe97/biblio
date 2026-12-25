<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ActiveReferenceExists implements ValidationRule
{
    /**
     * @var array<string, string>
     */
    private const ALLOWED_TABLES = [
        'domains' => 'Le domaine sélectionné est invalide ou inactif.',
        'publishers' => "L'éditeur sélectionné est invalide ou inactif.",
        'licenses' => 'La licence sélectionnée est invalide ou inactive.',
    ];

    public function __construct(
        private readonly string $table,
        private readonly ?int $allowedCurrentId = null,
    ) {
        if (! array_key_exists($table, self::ALLOWED_TABLES)) {
            throw new InvalidArgumentException("Table de référence non prise en charge : {$table}.");
        }
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isPositiveInteger = is_int($value)
            ? $value > 0
            : (is_string($value) && ctype_digit($value) && (int) $value > 0);

        if (! $isPositiveInteger) {
            $fail(self::ALLOWED_TABLES[$this->table]);

            return;
        }

        $id = (int) $value;
        $query = DB::table($this->table)->where('id', $id);

        if ($this->allowedCurrentId === null || $id !== $this->allowedCurrentId) {
            $query->where('is_active', true);
        }

        if (! $query->exists()) {
            $fail(self::ALLOWED_TABLES[$this->table]);
        }
    }
}

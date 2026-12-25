<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SuspendUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $adminTarget = $this->route('admin');

        if ($adminTarget instanceof User) {
            return (bool) $this->user()?->can('suspend', $adminTarget);
        }

        return (bool) $this->user()?->isAdmin() && (bool) $this->user()?->isActive();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'Le motif de suspension est obligatoire.',
            'reason.max' => 'Le motif de suspension ne peut pas dépasser 2000 caractères.',
        ];
    }
}

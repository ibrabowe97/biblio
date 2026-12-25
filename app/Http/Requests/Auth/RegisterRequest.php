<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom complet est obligatoire.',
            'name.max' => 'Le nom complet ne peut pas dépasser 255 caractères.',
            'username.required' => "Le nom d'utilisateur est obligatoire.",
            'username.alpha_dash' => "Le nom d'utilisateur ne doit contenir que des lettres, chiffres, tirets et underscores.",
            'username.min' => "Le nom d'utilisateur doit contenir au moins 3 caractères.",
            'username.max' => "Le nom d'utilisateur ne peut pas dépasser 50 caractères.",
            'username.unique' => "Ce nom d'utilisateur est déjà utilisé.",
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
        ];
    }
}

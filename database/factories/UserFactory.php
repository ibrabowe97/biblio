<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->regexify('[a-z]{5,10}_[0-9]{3,5}'),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'bio' => fake()->optional()->sentence(12),
            'terms_accepted_at' => now(),
            'terms_version' => User::CURRENT_TERMS_VERSION,
            'role' => UserRole::Client,
            'status' => UserStatus::Active,
            'status_reason' => null,
            'suspended_at' => null,
            'archived_at' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function suspended(?string $reason = 'Compte suspendu par modération.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Suspended,
            'status_reason' => $reason,
            'suspended_at' => now(),
        ]);
    }

    public function archived(?string $reason = 'Compte archivé.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Archived,
            'status_reason' => $reason,
            'archived_at' => now(),
        ]);
    }

    public function withoutTerms(): static
    {
        return $this->state(fn (array $attributes) => [
            'terms_accepted_at' => null,
            'terms_version' => null,
        ]);
    }

    public function lightweight(): static
    {
        return $this->state(fn (array $attributes) => [
            'email' => null,
            'email_verified_at' => null,
            'terms_accepted_at' => null,
            'terms_version' => null,
        ]);
    }
}

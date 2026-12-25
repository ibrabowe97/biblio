<?php

namespace App\Policies;

use App\Models\User;

class AdminUserPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isActiveAdmin($user);
    }

    public function create(User $user): bool
    {
        return $this->isActiveAdmin($user);
    }

    public function update(User $user, User $target): bool
    {
        return $this->isActiveAdmin($user) && $target->isAdmin();
    }

    public function suspend(User $user, User $target): bool
    {
        if (! $this->isActiveAdmin($user) || ! $target->isAdmin() || $user->id === $target->id) {
            return false;
        }

        if ($target->isActive()) {
            return User::query()->admins()->active()->count() > 1;
        }

        return true;
    }

    public function delete(User $user, User $target): bool
    {
        if (! $this->isActiveAdmin($user) || ! $target->isAdmin() || $user->id === $target->id) {
            return false;
        }

        if ($target->isActive()) {
            return User::query()->admins()->active()->count() > 1;
        }

        return true;
    }

    private function isActiveAdmin(User $user): bool
    {
        return $user->isAdmin() && $user->isActive();
    }
}

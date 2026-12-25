<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Http\Requests\Admin\SuspendUserRequest;
use App\Http\Requests\Admin\UpdateAdminUserRequest;
use App\Models\User;
use App\Notifications\AccountStatusChangedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $admins = User::query()
            ->admins()
            ->latest()
            ->paginate(15);

        $activeAdminsCount = User::query()->admins()->active()->count();

        return view('admin.admins.index', compact('admins', 'activeAdminsCount'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.admins.create');
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        $email = filled($request->input('email'))
            ? mb_strtolower($request->string('email')->trim()->toString())
            : null;

        User::query()->create([
            'name' => $request->string('name')->trim()->toString(),
            'username' => $request->string('username')->trim()->toString(),
            'email' => $email,
            'email_verified_at' => $email !== null ? now() : null,
            'password' => $request->string('password')->toString(),
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('status', 'Nouveau compte administrateur créé avec succès.');
    }

    public function edit(User $admin): View
    {
        abort_unless($admin->isAdmin(), 404);
        Gate::authorize('update', $admin);

        return view('admin.admins.edit', compact('admin'));
    }

    public function update(UpdateAdminUserRequest $request, User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin(), 404);
        Gate::authorize('update', $admin);

        $email = filled($request->input('email'))
            ? mb_strtolower($request->string('email')->trim()->toString())
            : null;

        $data = [
            'name' => $request->string('name')->trim()->toString(),
            'username' => $request->string('username')->trim()->toString(),
            'email' => $email,
        ];

        if ($email !== null && $admin->email_verified_at === null) {
            $data['email_verified_at'] = now();
        }

        if (filled($request->input('password'))) {
            $data['password'] = $request->string('password')->toString();
        }

        $admin->update($data);

        return redirect()
            ->route('admin.admins.index')
            ->with('status', "Le compte administrateur de {$admin->name} a été mis à jour.");
    }

    public function suspend(SuspendUserRequest $request, User $admin): RedirectResponse
    {
        Gate::authorize('suspend', $admin);

        $reason = $request->string('reason')->trim()->toString();

        $admin->update([
            'status' => UserStatus::Suspended,
            'status_reason' => $reason,
            'suspended_at' => now(),
        ]);

        $admin->notify(new AccountStatusChangedNotification(UserStatus::Suspended, $reason));

        return redirect()
            ->route('admin.admins.index')
            ->with('status', "Le compte administrateur de {$admin->name} a été suspendu.");
    }

    public function reactivate(User $admin): RedirectResponse
    {
        abort_unless($admin->isAdmin(), 404);
        Gate::authorize('update', $admin);

        $admin->update([
            'status' => UserStatus::Active,
            'status_reason' => null,
            'suspended_at' => null,
            'archived_at' => null,
        ]);

        $admin->notify(new AccountStatusChangedNotification(UserStatus::Active));

        return redirect()
            ->route('admin.admins.index')
            ->with('status', "Le compte administrateur de {$admin->name} a été réactivé.");
    }

    public function destroy(User $admin): RedirectResponse
    {
        Gate::authorize('delete', $admin);

        $adminName = $admin->name;

        $admin->documents()->get()->each->delete();
        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('status', "Le compte administrateur de {$adminName} a été supprimé définitivement.");
    }
}

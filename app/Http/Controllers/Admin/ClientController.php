<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArchiveUserRequest;
use App\Http\Requests\Admin\SuspendUserRequest;
use App\Models\User;
use App\Notifications\AccountStatusChangedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->query('q'),
            'status' => $request->query('status'),
        ];

        $validStatus = UserStatus::tryFrom((string) ($filters['status'] ?? ''));

        $clients = User::query()
            ->clients()
            ->withCount(['documents', 'reviews'])
            ->when($validStatus, fn (Builder $query) => $query->where('status', $validStatus->value))
            ->when(filled($filters['q']), function (Builder $query) use ($filters): void {
                $term = trim((string) $filters['q']);
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('username', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusCounts = [
            'all' => User::query()->clients()->count(),
            'active' => User::query()->clients()->where('status', UserStatus::Active->value)->count(),
            'suspended' => User::query()->clients()->where('status', UserStatus::Suspended->value)->count(),
            'archived' => User::query()->clients()->where('status', UserStatus::Archived->value)->count(),
        ];

        return view('admin.clients.index', compact('clients', 'filters', 'statusCounts'));
    }

    public function suspend(SuspendUserRequest $request, User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $reason = $request->string('reason')->trim()->toString();

        $client->update([
            'status' => UserStatus::Suspended,
            'status_reason' => $reason,
            'suspended_at' => now(),
        ]);

        $client->notify(new AccountStatusChangedNotification(UserStatus::Suspended, $reason));

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$client->name} a été suspendu.");
    }

    public function reactivate(User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $client->update([
            'status' => UserStatus::Active,
            'status_reason' => null,
            'suspended_at' => null,
            'archived_at' => null,
        ]);

        $client->notify(new AccountStatusChangedNotification(UserStatus::Active));

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$client->name} a été réactivé.");
    }

    public function archive(ArchiveUserRequest $request, User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $reason = $request->string('reason')->trim()->toString();

        $client->update([
            'status' => UserStatus::Archived,
            'status_reason' => $reason,
            'archived_at' => now(),
        ]);

        $client->notify(new AccountStatusChangedNotification(UserStatus::Archived, $reason));

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$client->name} a été archivé.");
    }

    public function destroy(User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $clientName = $client->name;

        $client->documents()->get()->each->delete();
        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$clientName} et ses documents ont été supprimés définitivement.");
    }
}

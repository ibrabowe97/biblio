<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArchiveUserRequest;
use App\Http\Requests\Admin\SuspendUserRequest;
use App\Models\User;
use App\Support\ActiveReferences;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $filters = ActiveReferences::sanitizeFilters($request, ['q', 'status']);

        $validStatus = $filters['status'] !== null ? UserStatus::tryFrom($filters['status']) : null;

        $clients = User::query()
            ->clients()
            ->withCount(['documents', 'reviews'])
            ->when($validStatus, fn (Builder $query) => $query->where('status', $validStatus->value))
            ->when($filters['q'] !== null, function (Builder $query) use ($filters): void {
                $term = $filters['q'];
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

        $client->suspend($request->string('reason')->trim()->toString());

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$client->name} a été suspendu.");
    }

    public function reactivate(User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $client->reactivate();

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$client->name} a été réactivé.");
    }

    public function archive(ArchiveUserRequest $request, User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $client->archive($request->string('reason')->trim()->toString());

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$client->name} a été archivé.");
    }

    public function destroy(User $client): RedirectResponse
    {
        abort_unless($client->role === UserRole::Client, 404);

        $clientName = $client->name;

        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('status', "Le compte de {$clientName} et ses documents ont été supprimés définitivement.");
    }
}

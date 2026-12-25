<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentStatus;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kpis = [
            'documents_pending' => Document::query()->where('status', DocumentStatus::Pending->value)->count(),
            'documents_approved' => Document::query()->where('status', DocumentStatus::Approved->value)->count(),
            'documents_changes_requested' => Document::query()->where('status', DocumentStatus::ChangesRequested->value)->count(),
            'documents_rejected' => Document::query()->where('status', DocumentStatus::Rejected->value)->count(),
            'clients_active' => User::query()->clients()->where('status', UserStatus::Active->value)->count(),
            'clients_suspended' => User::query()->clients()->where('status', UserStatus::Suspended->value)->count(),
            'clients_archived' => User::query()->clients()->where('status', UserStatus::Archived->value)->count(),
            'reviews_total' => Review::query()->count(),
            'admins_active' => User::query()->admins()->active()->count(),
        ];

        $latestPendingDocuments = Document::query()
            ->with(['user', 'domain', 'publisher'])
            ->where('status', DocumentStatus::Pending->value)
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('kpis', 'latestPendingDocuments'));
    }
}

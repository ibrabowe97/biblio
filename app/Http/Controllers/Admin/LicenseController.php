<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GuardsReferencedDeletion;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLicenseRequest;
use App\Http\Requests\Admin\UpdateLicenseRequest;
use App\Models\License;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LicenseController extends Controller
{
    use GuardsReferencedDeletion;

    public function index(): View
    {
        $licenses = License::query()
            ->withCount('documents')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.licenses.index', compact('licenses'));
    }

    public function create(): View
    {
        return view('admin.licenses.create');
    }

    public function store(StoreLicenseRequest $request): RedirectResponse
    {
        License::query()->create($request->validated());

        return redirect()
            ->route('admin.licenses.index')
            ->with('status', 'Licence créée avec succès.');
    }

    public function edit(License $license): View
    {
        return view('admin.licenses.edit', compact('license'));
    }

    public function update(UpdateLicenseRequest $request, License $license): RedirectResponse
    {
        $license->update($request->validated());

        return redirect()
            ->route('admin.licenses.index')
            ->with('status', 'Licence mise à jour avec succès.');
    }

    public function destroy(License $license): RedirectResponse
    {
        return $this->destroyIfUnreferenced($license, 'admin.licenses.index', 'Licence supprimée avec succès.');
    }
}

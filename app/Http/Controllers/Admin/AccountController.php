<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAdminAccountRequest;
use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $admin = $request->user();

        return view('admin.account.show', compact('admin'));
    }

    public function update(UpdateAdminAccountRequest $request): RedirectResponse
    {
        $request->user()->updateAdminIdentity(
            name: $request->string('name')->toString(),
            username: $request->string('username')->toString(),
            email: $request->filled('email') ? $request->string('email')->toString() : null,
        );

        return redirect()
            ->route('admin.account.show')
            ->with('status', 'Vos informations administrateur ont été mises à jour.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->string('password')->toString(),
        ]);

        return redirect()
            ->route('admin.account.show')
            ->with('status', 'Votre mot de passe administrateur a été modifié avec succès.');
    }
}

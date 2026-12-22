<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\GetAdminSettingsAction;
use App\Actions\Admin\UpdateAdminSettingsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAdminSettingsRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

final class AdminSettingsController extends Controller
{

    public function edit(GetAdminSettingsAction $getAdminSettings): Response
    {
        return Inertia::render('Settings/Edit', [
            'settings' => $getAdminSettings(),
        ]);
    }

    public function update(UpdateAdminSettingsRequest $request, UpdateAdminSettingsAction $updateAdminSettings): RedirectResponse
    {
        $updateAdminSettings($request->toDto());

        return redirect()->route('admin.settings.edit')->with('status', 'settings-updated');
    }

}

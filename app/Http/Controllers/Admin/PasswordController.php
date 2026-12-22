<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\ModelManagers\User\UserModelManager;
use App\Models\UserModel;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

final class PasswordController extends Controller
{

    public function edit(): Response
    {
        return Inertia::render('Account/Password');
    }

    public function update(UpdatePasswordRequest $request, UserModelManager $userModelManager): RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof UserModel);

        $userModelManager->update($user, ['password' => $request->newPassword()]);
        $request->session()->regenerate();

        return redirect()->route('admin.password.edit')->with('status', 'password-updated');
    }

}

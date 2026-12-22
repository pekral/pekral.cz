<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class TwoFactorSetupController extends Controller
{

    public function __invoke(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof UserModel);

        if ($user->hasConfirmedTwoFactor()) {
            if ($request->session()->get('status') !== 'two-factor-authentication-confirmed') {
                return redirect()->route('admin.articles.index');
            }

            return Inertia::render('Auth/TwoFactorSetup', [
                'step' => 'recovery-codes',
                'recoveryCodes' => $user->recoveryCodes(),
            ]);
        }

        if ($user->two_factor_secret === null) {
            return Inertia::render('Auth/TwoFactorSetup', ['step' => 'enable']);
        }

        return Inertia::render('Auth/TwoFactorSetup', [
            'step' => 'confirm',
            'qrCodeSvg' => $user->twoFactorQrCodeSvg(),
            'secretKey' => decrypt($user->two_factor_secret),
        ]);
    }

}

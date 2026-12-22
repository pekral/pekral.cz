<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use App\Models\UserModel;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Override;

final class HandleInertiaRequests extends Middleware
{

    /**
     * @var string
     */
    #[Override]
    protected $rootView = 'admin';

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user instanceof UserModel ? [
                    'email' => $user->email,
                    'name' => $user->name,
                    'role' => $user->role->value,
                ] : null,
            ],
            'flash' => [
                'status' => static fn (): mixed => $request->session()->get('status'),
            ],
        ];
    }

}

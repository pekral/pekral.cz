<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\ChangeUserRoleAction;
use App\Actions\Admin\CreateUserAccountAction;
use App\Actions\Admin\DeleteUserAccountAction;
use App\Data\Admin\UserAccountData;
use App\Enums\UserRole;
use App\Exceptions\AdminAccountLockoutException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserAccountRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\UserModel;
use App\Repositories\User\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class UserAccountController extends Controller
{

    public function index(UserRepository $userRepository): Response
    {
        return Inertia::render('Users/Index', [
            'roles' => array_map(static fn (UserRole $role): string => $role->value, UserRole::cases()),
            'users' => $userRepository->getAllOrderedByName()
                ->map(static fn (UserModel $user): UserAccountData => UserAccountData::fromModel($user)),
        ]);
    }

    public function store(StoreUserAccountRequest $request, CreateUserAccountAction $createUserAccount): RedirectResponse
    {
        $createUserAccount($request->toNewUserAccount());

        return redirect()->route('admin.users.index')->with('status', 'user-created');
    }

    public function update(UpdateUserRoleRequest $request, UserModel $user, ChangeUserRoleAction $changeUserRole): RedirectResponse
    {
        try {
            $changeUserRole($this->actor($request), $user, $request->role());
        } catch (AdminAccountLockoutException $exception) {
            throw ValidationException::withMessages(['role' => $exception->getMessage()]);
        }

        return redirect()->route('admin.users.index')->with('status', 'user-updated');
    }

    public function destroy(Request $request, UserModel $user, DeleteUserAccountAction $deleteUserAccount): RedirectResponse
    {
        try {
            $deleteUserAccount($this->actor($request), $user);
        } catch (AdminAccountLockoutException $exception) {
            throw ValidationException::withMessages(['user' => $exception->getMessage()]);
        }

        return redirect()->route('admin.users.index')->with('status', 'user-deleted');
    }

    private function actor(Request $request): UserModel
    {
        $actor = $request->user();
        assert($actor instanceof UserModel);

        return $actor;
    }

}

<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\CreateMcpTokenAction;
use App\Data\Admin\McpTokenListItemData;
use App\Enums\McpAbility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMcpTokenRequest;
use App\ModelManagers\User\UserModelManager;
use App\Models\UserModel;
use App\Repositories\User\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Sanctum\PersonalAccessToken;

final class McpAccessController extends Controller
{

    public function index(Request $request, UserRepository $userRepository): Response
    {
        $user = $this->currentUser($request);

        return Inertia::render('Mcp/Index', [
            'abilities' => array_map(static fn (McpAbility $ability): string => $ability->value, $user->role->mcpAbilities()),
            'endpoint' => route('admin.mcp'),
            'newToken' => $request->session()->get('mcp_token'),
            'tokens' => $userRepository->getApiTokens($user)
                ->map(static fn (PersonalAccessToken $token): McpTokenListItemData => McpTokenListItemData::fromModel($token)),
        ]);
    }

    public function store(StoreMcpTokenRequest $request, CreateMcpTokenAction $createMcpToken): RedirectResponse
    {
        $token = $createMcpToken($this->currentUser($request), $request->tokenName());

        return redirect()->route('admin.mcp.index')->with('mcp_token', $token->plainTextToken);
    }

    public function destroy(Request $request, int $token, UserModelManager $userModelManager): RedirectResponse
    {
        $userModelManager->revokeApiToken($this->currentUser($request), $token);

        return redirect()->route('admin.mcp.index')->with('status', 'mcp-token-revoked');
    }

    private function currentUser(Request $request): UserModel
    {
        $user = $request->user();
        assert($user instanceof UserModel);

        return $user;
    }

}

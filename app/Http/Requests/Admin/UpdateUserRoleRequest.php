<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use App\Concerns\UserAccountValidationRules;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateUserRoleRequest extends FormRequest
{

    use UserAccountValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->can('manage-users') === true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return self::userRoleRules();
    }

    public function role(): UserRole
    {
        return $this->enum('role', UserRole::class) ?? UserRole::Editor;
    }

}

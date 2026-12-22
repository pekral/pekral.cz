<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use App\Concerns\UserAccountValidationRules;
use App\Data\NewUserAccountData;
use Illuminate\Foundation\Http\FormRequest;

final class StoreUserAccountRequest extends FormRequest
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
        return self::newUserAccountRules();
    }

    public function toNewUserAccount(): NewUserAccountData
    {
        return NewUserAccountData::from($this->validated());
    }

}

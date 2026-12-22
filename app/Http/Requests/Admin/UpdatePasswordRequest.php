<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use App\Concerns\UserAccountValidationRules;
use Illuminate\Foundation\Http\FormRequest;

final class UpdatePasswordRequest extends FormRequest
{

    use UserAccountValidationRules;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return self::passwordChangeRules();
    }

    public function newPassword(): string
    {
        return $this->string('password')->toString();
    }

}

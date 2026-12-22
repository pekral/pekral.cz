<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

final class StoreMcpTokenRequest extends FormRequest
{

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60', 'regex:/^[\pL\pN ._-]+$/u'],
        ];
    }

    public function tokenName(): string
    {
        return $this->string('name')->toString();
    }

}

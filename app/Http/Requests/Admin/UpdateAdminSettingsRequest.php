<?php

declare(strict_types = 1);

namespace App\Http\Requests\Admin;

use App\Concerns\AdminSettingsValidationRules;
use App\Data\Admin\AdminSettingsData;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateAdminSettingsRequest extends FormRequest
{

    use AdminSettingsValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->can('manage-settings') === true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return self::adminSettingsRules();
    }

    public function toDto(): AdminSettingsData
    {
        return new AdminSettingsData(loginLifetimeHours: $this->integer('login_lifetime_hours'));
    }

}

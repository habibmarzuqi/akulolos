<?php

namespace App\Http\Requests\Identity;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m01.rbac') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191', 'regex:/^[a-z0-9_.-]+$/i'],
            'scope' => ['required', 'string', Rule::in(['global', 'tenant'])],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', 'max:191'],
        ];
    }
}

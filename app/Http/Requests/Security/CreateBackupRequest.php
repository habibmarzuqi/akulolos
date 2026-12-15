<?php

namespace App\Http\Requests\Security;

use Illuminate\Foundation\Http\FormRequest;

class CreateBackupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m21.backup') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'label' => ['nullable', 'string', 'max:50', 'alpha_dash'],
        ];
    }
}

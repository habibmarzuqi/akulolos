<?php

namespace App\Http\Requests\Security;

use Illuminate\Foundation\Http\FormRequest;

class VerifyRestoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m21.restore') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'path' => ['required', 'string', 'max:255'],
            'confirmation' => ['required', 'string', 'max:64'],
        ];
    }
}

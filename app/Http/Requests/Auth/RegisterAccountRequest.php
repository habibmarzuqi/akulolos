<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');
        $this->merge([
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : $this->input('email'),
            'phone' => is_string($phone) && trim($phone) === '' ? null : $phone,
        ]);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $activeConsent = (string) config('akulolos.identity.active_consent_version', '1.0');

        return [
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'string', 'email', 'max:191', Rule::unique(User::class, 'email')],
            'phone' => ['nullable', 'string', 'max:32', Rule::unique(User::class, 'phone')],
            'password' => ['required', 'confirmed', Password::defaults()],
            'consent_version' => ['required', 'string', Rule::in([$activeConsent])],
        ];
    }
}

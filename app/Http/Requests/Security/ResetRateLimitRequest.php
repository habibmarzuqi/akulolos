<?php

namespace App\Http\Requests\Security;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResetRateLimitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m21.rate-limit') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $limiters = array_keys((array) config('akulolos.security.rate_limits', []));

        return [
            'limiter' => ['required', 'string', Rule::in($limiters)],
            'subject_key' => ['required', 'string', 'max:191'],
        ];
    }
}

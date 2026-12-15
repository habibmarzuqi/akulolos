<?php

namespace App\Http\Requests\Identity;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'phone' => $this->normalizeOptionalString($this->input('phone')),
            'education' => $this->normalizeOptionalString($this->input('education')),
            'region' => $this->normalizeOptionalString($this->input('region')),
            'timezone' => is_string($this->input('timezone')) ? trim($this->input('timezone')) : $this->input('timezone'),
        ]);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->user();

        return [
            'name' => ['required', 'string', 'max:191'],
            'phone' => [
                'nullable',
                'string',
                'max:32',
                'regex:/^[0-9+\-\s()]{8,20}$/',
                Rule::unique(User::class, 'phone')->ignore($user->id),
            ],
            'education' => ['nullable', 'string', 'max:191'],
            'region' => ['nullable', 'string', 'max:191'],
            'timezone' => ['required', 'string', 'timezone:all', 'max:191'],
        ];
    }

    private function normalizeOptionalString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}

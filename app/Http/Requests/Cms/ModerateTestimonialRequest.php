<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModerateTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m02.testimoni') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', 'string', Rule::in(['approve', 'reject'])],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}

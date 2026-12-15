<?php

namespace App\Http\Requests\Cms;

use App\Domain\Cms\Actions\SeoAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSeoDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m02.seo') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'entries' => ['required', 'array', 'min:1'],
            'entries.*.meta_title' => ['nullable', 'string', 'max:160'],
            'entries.*.meta_description' => ['nullable', 'string', 'max:320'],
            'entries.*.canonical_url' => ['nullable', 'string', 'max:500'],
            'entries.*.robots' => ['required', 'string', Rule::in(SeoAction::ALLOWED_ROBOTS)],
        ];
    }
}

<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

class SaveFaqCategoryDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m02.faq') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:191'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.question' => ['required', 'string', 'max:255'],
            'items.*.answer' => ['required', 'string', 'max:10000'],
        ];
    }
}

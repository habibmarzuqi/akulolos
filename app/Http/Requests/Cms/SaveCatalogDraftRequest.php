<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

class SaveCatalogDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m02.katalog') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:65535'],
        ];
    }
}

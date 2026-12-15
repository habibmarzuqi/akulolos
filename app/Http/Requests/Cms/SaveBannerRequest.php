<?php

namespace App\Http\Requests\Cms;

use App\Domain\Cms\Actions\BannerAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m02.banner') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'media_id' => ['required', 'integer', 'exists:media_files,id'],
            'title' => ['required', 'string', 'max:191'],
            'target_url' => ['nullable', 'string', 'max:500'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['required', 'string', Rule::in(BannerAction::ALLOWED_STATUSES)],
        ];
    }
}

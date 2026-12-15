<?php

namespace App\Http\Requests\MasterData;

use App\Domain\MasterData\Actions\ProgramAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('m03.program') ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:191', 'regex:/^[a-z0-9-]+$/i'],
            'name' => ['required', 'string', 'max:191'],
            'status' => ['required', 'string', Rule::in(ProgramAction::ALLOWED_STATUSES)],
        ];
    }
}

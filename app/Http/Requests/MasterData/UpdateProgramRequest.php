<?php

namespace App\Http\Requests\MasterData;

use App\Domain\MasterData\Actions\ProgramAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgramRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:191'],
            'status' => ['required', 'string', Rule::in(ProgramAction::ALLOWED_STATUSES)],
        ];
    }
}

<?php

namespace App\Http\Requests\Identity;

use App\Domain\Identity\Actions\PenghapusanAkunAction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestAccountDeletionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'confirmation' => ['required', 'string', Rule::in([PenghapusanAkunAction::REQUIRED_CONFIRMATION])],
        ];
    }
}

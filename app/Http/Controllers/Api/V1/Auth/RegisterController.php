<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domain\Identity\Actions\RegisterAccount;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterAccountRequest;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function __invoke(RegisterAccountRequest $request, RegisterAccount $registerAccount): JsonResponse
    {
        /** @var array{name: string, email: string, phone?: string|null, password: string, consent_version: string} $validated */
        $validated = $request->validated();

        $user = $registerAccount->execute($validated);

        return response()->json([
            'user_id' => $user->id,
            'verification_required' => true,
        ], 201);
    }
}

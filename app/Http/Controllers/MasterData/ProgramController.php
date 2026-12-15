<?php

namespace App\Http\Controllers\MasterData;

use App\Domain\MasterData\Actions\ProgramAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreProgramRequest;
use App\Http\Requests\MasterData\UpdateProgramRequest;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class ProgramController extends Controller
{
    public function store(StoreProgramRequest $request, ProgramAction $programAction): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $program = $programAction->create(
                $actor,
                (string) $request->validated('slug'),
                (string) $request->validated('name'),
                (string) $request->validated('status'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master_data' => $e->getMessage()]);
        }

        return back()->with('status', "Program '{$program->name}' berhasil dibuat.");
    }

    public function update(
        UpdateProgramRequest $request,
        Program $program,
        ProgramAction $programAction,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $updated = $programAction->update(
                $actor,
                $program,
                (string) $request->validated('name'),
                (string) $request->validated('status'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master_data' => $e->getMessage()]);
        }

        return back()->with('status', "Program '{$updated->name}' diperbarui.");
    }

    public function destroy(Program $program, ProgramAction $programAction): RedirectResponse
    {
        Gate::authorize('m03.program');

        /** @var User $actor */
        $actor = request()->user();

        try {
            $programAction->delete($actor, $program);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['master_data' => $e->getMessage()]);
        }

        return back()->with('status', 'Program berhasil dihapus.');
    }
}

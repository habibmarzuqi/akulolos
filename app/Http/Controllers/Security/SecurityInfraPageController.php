<?php

namespace App\Http\Controllers\Security;

use App\Domain\Security\Actions\BackupAction;
use App\Domain\Security\Actions\RateLimitAction;
use App\Domain\Security\Actions\RestoreAction;
use App\Domain\Security\Queries\SecurityInfraQuery;
use App\Domain\Security\Services\EnkripsiService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Security\CreateBackupRequest;
use App\Http\Requests\Security\ResetRateLimitRequest;
use App\Http\Requests\Security\VerifyRestoreRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;
use RuntimeException;

class SecurityInfraPageController extends Controller
{
    public function index(Request $request, SecurityInfraQuery $query): Response
    {
        Gate::authorize('security.viewAny');

        $search = trim((string) $request->query('search', ''));
        $severity = trim((string) $request->query('severity', ''));

        return Inertia::render('admin/security-and-infra', [
            ...$query->summary($search, $severity),
            'abilities' => [
                'canBackup' => $request->user()?->can('m21.backup') ?? false,
                'canRestore' => $request->user()?->can('m21.restore') ?? false,
                'canManageRateLimit' => $request->user()?->can('m21.rate-limit') ?? false,
            ],
        ]);
    }

    public function createBackup(
        CreateBackupRequest $request,
        EnkripsiService $encryption,
        BackupAction $backupAction,
    ): RedirectResponse {
        $encryption->assertTls($request);

        /** @var User $actor */
        $actor = $request->user();
        $label = (string) ($request->validated('label') ?? 'manual');

        $result = $backupAction->execute($actor, $label);

        return back()->with('status', "Backup terenkripsi dibuat: {$result['path']}");
    }

    public function verifyRestore(
        VerifyRestoreRequest $request,
        EnkripsiService $encryption,
        RestoreAction $restoreAction,
    ): RedirectResponse {
        $encryption->assertTls($request);

        /** @var User $actor */
        $actor = $request->user();

        try {
            $result = $restoreAction->verify(
                actor: $actor,
                path: (string) $request->validated('path'),
                confirmation: (string) $request->validated('confirmation'),
            );
        } catch (InvalidArgumentException|RuntimeException $e) {
            return back()->withErrors(['restore' => $e->getMessage()]);
        }

        return back()->with('status', "Verifikasi restore berhasil ({$result['tables_count']} tabel): {$result['path']}");
    }

    public function resetRateLimit(
        ResetRateLimitRequest $request,
        RateLimitAction $rateLimitAction,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();

        $result = $rateLimitAction->reset(
            limiter: (string) $request->validated('limiter'),
            subjectKey: (string) $request->validated('subject_key'),
            actor: $actor,
        );

        return back()->with('status', "Rate limit direset: {$result['limiter']} ({$result['subject_key']})");
    }
}

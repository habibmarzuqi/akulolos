<?php

namespace App\Domain\MasterData\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Program;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProgramAction
{
    /**
     * @var list<string>
     */
    public const ALLOWED_STATUSES = ['draft', 'active', 'archived'];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function normalizeSlug(string $slug): string
    {
        $normalized = strtolower(trim($slug));
        if ($normalized === '' || preg_match('/^[a-z0-9-]+$/', $normalized) !== 1) {
            throw new InvalidArgumentException('Slug program hanya boleh berisi huruf kecil, angka, dan tanda hubung.');
        }

        return $normalized;
    }

    public function create(User $actor, string $slug, string $name, string $status = 'draft'): Program
    {
        $normalizedSlug = $this->normalizeSlug($slug);
        $cleanName = trim($name);
        if ($cleanName === '') {
            throw new InvalidArgumentException('Nama program tidak boleh kosong.');
        }

        if (! in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Status program tidak valid.');
        }

        return DB::transaction(function () use ($actor, $normalizedSlug, $cleanName, $status): Program {
            if (Program::query()->where('slug', $normalizedSlug)->exists()) {
                throw new InvalidArgumentException("Program dengan slug '{$normalizedSlug}' sudah ada.");
            }

            $program = Program::query()->create([
                'slug' => $normalizedSlug,
                'name' => $cleanName,
                'status' => $status,
            ]);

            $this->audit->log(
                action: 'm03.program.created',
                resourceType: 'program',
                resourceId: $program->id,
                actor: $actor,
                metadata: [
                    'slug' => $program->slug,
                    'status' => $program->status,
                ],
            );

            return $program;
        });
    }

    public function update(User $actor, Program $program, string $name, string $status): Program
    {
        $cleanName = trim($name);
        if ($cleanName === '') {
            throw new InvalidArgumentException('Nama program tidak boleh kosong.');
        }

        if (! in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Status program tidak valid.');
        }

        return DB::transaction(function () use ($actor, $program, $cleanName, $status): Program {
            $program->forceFill([
                'name' => $cleanName,
                'status' => $status,
            ])->save();

            $this->audit->log(
                action: 'm03.program.updated',
                resourceType: 'program',
                resourceId: $program->id,
                actor: $actor,
                metadata: [
                    'slug' => $program->slug,
                    'status' => $program->status,
                ],
            );

            return $program->refresh();
        });
    }

    public function delete(User $actor, Program $program): void
    {
        if ($program->periods()->exists() || $program->competencies()->exists()) {
            throw new InvalidArgumentException('Program tidak dapat dihapus karena sudah direferensikan oleh periode atau kompetensi.');
        }

        $programId = $program->id;
        $slug = $program->slug;

        DB::transaction(function () use ($actor, $program, $programId, $slug): void {
            $program->delete();

            $this->audit->log(
                action: 'm03.program.deleted',
                resourceType: 'program',
                resourceId: $programId,
                actor: $actor,
                metadata: ['slug' => $slug],
            );
        });
    }
}

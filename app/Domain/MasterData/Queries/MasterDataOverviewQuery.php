<?php

namespace App\Domain\MasterData\Queries;

use App\Domain\MasterData\Actions\ProgramAction;
use App\Models\Competency;
use App\Models\Formation;
use App\Models\Institution;
use App\Models\Period;
use App\Models\Program;

class MasterDataOverviewQuery
{
    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $programs = Program::query()
            ->withCount(['periods', 'competencies'])
            ->orderBy('name')
            ->get()
            ->map(static fn (Program $program): array => [
                'id' => $program->id,
                'slug' => $program->slug,
                'name' => $program->name,
                'status' => $program->status,
                'periods_count' => (int) $program->periods_count,
                'competencies_count' => (int) $program->competencies_count,
                'created_at' => $program->created_at?->toISOString(),
            ])
            ->all();

        return [
            'stats' => [
                'programs' => Program::query()->count(),
                'periods' => Period::query()->count(),
                'competencies' => Competency::query()->count(),
                'institutions' => Institution::query()->count(),
                'formations' => Formation::query()->count(),
            ],
            'programs' => $programs,
            'allowed_program_statuses' => ProgramAction::ALLOWED_STATUSES,
        ];
    }
}

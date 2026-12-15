<?php

namespace Tests\Feature\MasterData;

use App\Domain\Identity\Actions\RbacAction;
use App\Models\Competency;
use App\Models\Period;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthorized_user_cannot_access_pg022_or_mutate_programs(): void
    {
        $ordinaryUser = User::factory()->create();

        $this->actingAs($ordinaryUser)
            ->get(route('admin.master_data.index'))
            ->assertForbidden();

        $this->actingAs($ordinaryUser)
            ->post(route('admin.master_data.programs.store'), [
                'slug' => 'cpns',
                'name' => 'CPNS',
                'status' => 'active',
            ])
            ->assertForbidden();
    }

    public function test_program_admin_can_crud_programs_and_deletion_is_rejected_when_referenced(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $admin = User::factory()->create();
        $role = $rbac->createRole($admin, 'program_admin', 'global', ['m03.program']);
        $rbac->assignGlobalRole($admin, $admin, $role);

        $this->actingAs($admin)
            ->get(route('admin.master_data.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/master-data')
                ->where('abilities.canManagePrograms', true)
            );

        // Create program
        $this->actingAs($admin)
            ->post(route('admin.master_data.programs.store'), [
                'slug' => 'cpns-skd',
                'name' => 'CPNS Seleksi Kompetensi Dasar',
                'status' => 'draft',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $program = Program::query()->where('slug', 'cpns-skd')->firstOrFail();

        // Duplicate slug rejected
        $this->actingAs($admin)
            ->post(route('admin.master_data.programs.store'), [
                'slug' => 'cpns-skd',
                'name' => 'Duplikat',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('master_data');

        // Update name and status (slug stays immutable)
        $this->actingAs($admin)
            ->put(route('admin.master_data.programs.update', ['program' => $program->id]), [
                'slug' => 'tampered-slug',
                'name' => 'CPNS SKD 2026',
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors();

        $program->refresh();
        $this->assertSame('cpns-skd', $program->slug);
        $this->assertSame('CPNS SKD 2026', $program->name);
        $this->assertSame('active', $program->status);

        // Referenced by period -> deletion must be rejected
        $period = Period::query()->create([
            'program_id' => $program->id,
            'year' => 2026,
            'version' => 1,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.master_data.programs.destroy', ['program' => $program->id]))
            ->assertSessionHasErrors('master_data');
        $this->assertDatabaseHas('programs', ['id' => $program->id]);

        // Also rejected when referenced by competency
        $period->delete();
        $competency = Competency::query()->create([
            'program_id' => $program->id,
            'parent_id' => null,
            'name' => 'TWK',
            'code' => 'TWK',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.master_data.programs.destroy', ['program' => $program->id]))
            ->assertSessionHasErrors('master_data');

        // Unreferenced program can be deleted cleanly
        $competency->delete();
        $this->actingAs($admin)
            ->delete(route('admin.master_data.programs.destroy', ['program' => $program->id]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'm03.program.deleted',
        ]);
    }
}

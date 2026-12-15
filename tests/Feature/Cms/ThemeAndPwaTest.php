<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Services\TemaService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use InvalidArgumentException;
use Tests\TestCase;

class ThemeAndPwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_tema_service_validates_modes_and_pg018_exposes_theme_config(): void
    {
        $tema = app(TemaService::class);

        $this->assertSame('dark', $tema->validateMode('DARK'));
        $this->assertSame('system', $tema->normalizeMode('unknown-mode'));

        $this->expectException(InvalidArgumentException::class);
        $tema->validateMode('neon');
    }

    public function test_pg018_includes_theme_options(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('app.settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('app/settings')
                ->where('theme.default_mode', 'system')
                ->where('theme.allowed_modes', ['light', 'dark', 'system'])
            );
    }

    public function test_pwa_manifest_service_worker_and_offline_fallback_work_without_caching_private_paths(): void
    {
        $this->get(route('pwa.manifest'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json; charset=UTF-8')
            ->assertJson([
                'short_name' => 'AKULOLOS',
                'start_url' => '/',
                'display' => 'standalone',
            ]);

        $swResponse = $this->get(route('pwa.sw'));
        $swResponse
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript; charset=UTF-8');

        $this->assertStringContainsString('no-store', (string) $swResponse->headers->get('Cache-Control'));

        $script = $swResponse->getContent();
        $this->assertIsString($script);
        $this->assertStringContainsString("'/offline'", $script);
        $this->assertStringContainsString('"/api/"', $script);
        $this->assertStringContainsString('"/app/"', $script);
        $this->assertStringContainsString('"/admin/"', $script);

        $this->get(route('pwa.offline'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('public/offline'));
    }
}

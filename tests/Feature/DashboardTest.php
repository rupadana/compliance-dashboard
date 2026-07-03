<?php

namespace Tests\Feature;

use App\Models\IsoControl;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_with_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::first())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Certification Readiness')
            ->assertSee('Compliance Pulse')
            ->assertSee('Annex A Progress by Theme');
    }

    public function test_dashboard_renders_with_empty_database(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_seeder_loads_all_93_annex_a_controls(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(93, IsoControl::count());
        $this->assertSame(37, IsoControl::where('theme', 'organizational')->count());
        $this->assertSame(8, IsoControl::where('theme', 'people')->count());
        $this->assertSame(14, IsoControl::where('theme', 'physical')->count());
        $this->assertSame(34, IsoControl::where('theme', 'technological')->count());
    }

    public function test_control_status_can_be_updated(): void
    {
        $this->seed(DatabaseSeeder::class);
        $control = IsoControl::firstWhere('code', '5.1');

        $this->actingAs(User::first())
            ->patch(route('controls.update', $control), ['status' => 'implemented'])
            ->assertRedirect();

        $this->assertSame('implemented', $control->fresh()->status);
    }

    public function test_compliance_pages_render(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::first();

        foreach (['/controls', '/policies', '/risks', '/audit-log', '/users'] as $path) {
            $this->actingAs($user)->get($path)->assertOk();
        }
    }
}

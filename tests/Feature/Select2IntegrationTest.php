<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Select2IntegrationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_ajax_options_endpoint_returns_searchable_options(): void
    {
        $this->actingAs($this->admin)
            ->getJson(route('internal.ajax.options', ['type' => 'users', 'q' => 'admin']))
            ->assertOk()
            ->assertJsonStructure(['results' => [['id', 'text']]]);

        foreach (['roles', 'departments', 'units', 'positions', 'branches', 'leave_types', 'attendance_reasons', 'office_locations', 'projects'] as $type) {
            $this->actingAs($this->admin)
                ->getJson(route('internal.ajax.options', ['type' => $type]))
                ->assertOk()
                ->assertJsonStructure(['results']);
        }
    }

    public function test_pages_load_select2_assets_and_config(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('select2-init.js', false)
            ->assertSee('rstSelect2OptionsUrl', false)
            ->assertSee('select2-container', false);
    }
}

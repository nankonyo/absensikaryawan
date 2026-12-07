<?php

namespace Tests\Feature\Admin;

use App\Models\OfficeLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficeLocationPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_office_location_pages_render(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $location = OfficeLocation::create([
            'name' => 'Kantor Pusat Uji',
            'latitude' => -6.2,
            'longitude' => 106.816666,
            'radius' => 100,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.office-locations.index'))
            ->assertOk()
            ->assertSee('Kantor Pusat Uji');

        $this->actingAs($admin)->get(route('admin.office-locations.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.office-locations.show', $location))->assertOk();
        $this->actingAs($admin)->get(route('admin.office-locations.edit', $location))->assertOk();
    }

    public function test_office_location_crud_works(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.office-locations.store'), [
            'name' => 'Kantor Cabang Uji',
            'latitude' => -6.3,
            'longitude' => 106.9,
            'radius' => 150,
            'is_active' => 1,
        ])->assertRedirect(route('admin.office-locations.index'));

        $location = OfficeLocation::where('name', 'Kantor Cabang Uji')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.office-locations.update', $location), [
            'name' => 'Kantor Cabang Diubah',
            'latitude' => -6.31,
            'longitude' => 106.91,
            'radius' => 200,
            'is_active' => 0,
        ])->assertRedirect(route('admin.office-locations.index'));

        $this->assertEquals('Kantor Cabang Diubah', $location->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.office-locations.destroy', $location))
            ->assertRedirect(route('admin.office-locations.index'));

        $this->assertDatabaseMissing('office_locations', ['id' => $location->id]);
    }
}

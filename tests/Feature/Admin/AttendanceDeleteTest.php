<?php

namespace Tests\Feature\Admin;

use App\Models\Attendance;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_single_attendance_record(): void
    {
        $admin = $this->admin();
        $attendance = Attendance::create([
            'user_id' => $admin->id,
            'date' => '2026-12-10',
            'check_in' => '08:00:00',
            'status' => 'valid',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.attendances.destroy', $attendance))
            ->assertRedirect();

        $this->assertDatabaseMissing('attendances', ['id' => $attendance->id]);
    }

    public function test_admin_can_bulk_delete_checked_attendance_records(): void
    {
        $admin = $this->admin();
        $first = Attendance::create([
            'user_id' => $admin->id,
            'date' => '2026-12-10',
            'check_in' => '08:00:00',
            'status' => 'valid',
        ]);
        $second = Attendance::create([
            'user_id' => $admin->id,
            'date' => '2026-12-11',
            'check_in' => '08:00:00',
            'status' => 'valid',
        ]);
        $keep = Attendance::create([
            'user_id' => $admin->id,
            'date' => '2026-12-12',
            'check_in' => '08:00:00',
            'status' => 'valid',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.attendances.index'))
            ->assertOk()
            ->assertSee('attendance-bulk-checkbox', false)
            ->assertSee('name="ids[]"', false)
            ->assertSee('attendance-bulk-delete-form', false);

        $this->actingAs($admin)
            ->delete(route('admin.attendances.bulk-destroy'), [
                'ids' => [$first->id, $second->id],
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('attendances', ['id' => $first->id]);
        $this->assertDatabaseMissing('attendances', ['id' => $second->id]);
        $this->assertDatabaseHas('attendances', ['id' => $keep->id]);
    }

    private function admin(): User
    {
        $role = Role::create(['name' => 'admin', 'display_name' => 'Admin']);

        return User::factory()->create(['role_id' => $role->id]);
    }
}

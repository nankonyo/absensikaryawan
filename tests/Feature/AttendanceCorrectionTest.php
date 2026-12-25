<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceCorrectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_submit_forgot_attendance_report(): void
    {
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $user = User::factory()->create(['role_id' => $staffRole->id]);

        $this->actingAs($user)
            ->get(route('karyawan.attendance.corrections.create'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email);

        $this->actingAs($user)
            ->post(route('karyawan.attendance.corrections.store'), [
                'date' => now()->subDay()->toDateString(),
                'check_in_time' => '08:05',
                'check_out_time' => '17:00',
                'reason' => 'Lupa scan wajah',
            ])
            ->assertRedirect(route('karyawan.attendance.corrections.index'));

        $this->assertTrue(
            AttendanceCorrection::where('user_id', $user->id)
                ->whereDate('date', now()->subDay()->toDateString())
                ->where('check_in_time', '08:05')
                ->where('check_out_time', '17:00')
                ->where('reason', 'Lupa scan wajah')
                ->where('status', 'pending')
                ->exists()
        );
    }

    public function test_employee_report_requires_a_time_and_blocks_duplicate_pending_report(): void
    {
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $user = User::factory()->create(['role_id' => $staffRole->id]);
        $date = now()->subDay()->toDateString();

        $this->actingAs($user)
            ->post(route('karyawan.attendance.corrections.store'), [
                'date' => $date,
                'reason' => 'Lupa absen',
            ])
            ->assertSessionHasErrors('check_in_time');

        $this->actingAs($user)
            ->post(route('karyawan.attendance.corrections.store'), [
                'date' => $date,
                'check_in_time' => '08:00',
                'reason' => 'Lupa absen',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('karyawan.attendance.corrections.store'), [
                'date' => $date,
                'check_in_time' => '08:10',
                'reason' => 'Lupa absen lagi',
            ])
            ->assertSessionHasErrors('date');
    }

    public function test_admin_can_adjust_date_and_times_and_approve_report(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employee = User::factory()->create(['role_id' => $staffRole->id]);

        $correction = AttendanceCorrection::create([
            'user_id' => $employee->id,
            'date' => '2026-12-01',
            'check_in_time' => '08:00',
            'reason' => 'Lupa scan',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.attendance-corrections.index'))
            ->assertOk()
            ->assertSee($employee->name)
            ->assertSee('Lupa scan');

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.approve', $correction), [
                'date' => '2026-12-02',
                'check_in_time' => '07:55',
                'check_out_time' => '17:10',
                'review_notes' => 'Sesuai laporan',
            ])
            ->assertRedirect();

        $attendance = Attendance::where('user_id', $employee->id)->whereDate('date', '2026-12-02')->firstOrFail();
        $this->assertSame('valid', $attendance->status);
        $this->assertSame($admin->id, $attendance->verified_by);
        $this->assertSame('07:55', \Carbon\Carbon::parse($attendance->check_in)->format('H:i'));
        $this->assertSame('17:10', \Carbon\Carbon::parse($attendance->check_out)->format('H:i'));
        $this->assertSame('approved', $correction->fresh()->status);
        $this->assertSame($attendance->id, $correction->fresh()->attendance_id);
    }

    public function test_admin_can_reject_report_with_note(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employee = User::factory()->create(['role_id' => $staffRole->id]);

        $correction = AttendanceCorrection::create([
            'user_id' => $employee->id,
            'date' => now()->toDateString(),
            'check_in_time' => '08:00',
            'reason' => 'Lupa scan',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.reject', $correction), [])
            ->assertSessionHasErrors('review_notes');

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.reject', $correction), [
                'review_notes' => 'Tidak ada bukti',
            ])
            ->assertRedirect();

        $this->assertSame('rejected', $correction->fresh()->status);
        $this->assertDatabaseMissing('attendances', ['user_id' => $employee->id]);
    }

    public function test_admin_can_fill_manual_attendance_for_all_employees_in_a_date_range_without_face_verification(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employeeA = User::factory()->create(['role_id' => $staffRole->id]);
        $employeeB = User::factory()->create(['role_id' => $staffRole->id]);

        $this->actingAs($admin)
            ->get(route('admin.attendance-corrections.index'))
            ->assertOk()
            ->assertSee(__('ui.add_manual_attendance'))
            ->assertSee(__('ui.manual_attendance_all_employees'))
            ->assertSee('name="user"', false);

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.manual'), [
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-02',
                'check_in_time' => '08:00',
                'check_out_time' => '17:00',
                'work_mode' => 'WFO',
            ])
            ->assertRedirect();

        foreach ([$employeeA, $employeeB] as $employee) {
            $rows = Attendance::where('user_id', $employee->id)
                ->whereDate('date', '>=', '2026-12-01')
                ->whereDate('date', '<=', '2026-12-02')
                ->get();

            $this->assertCount(2, $rows);

            foreach ($rows as $row) {
                $this->assertSame('valid', $row->status);
                $this->assertNull($row->check_in_photo);
                $this->assertNull($row->check_in_face_score);
                $this->assertSame('08:00', \Carbon\Carbon::parse($row->check_in)->format('H:i'));
                $this->assertSame('17:00', \Carbon\Carbon::parse($row->check_out)->format('H:i'));
            }
        }
    }

    public function test_bulk_and_manual_range_attendance_skip_employees_on_approved_leave(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employee = User::factory()->create(['role_id' => $staffRole->id]);
        $leaveType = LeaveType::create(['name' => 'Cuti Tahunan', 'category' => 'cuti']);

        $leave = Leave::create([
            'user_id' => $employee->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-11',
            'days' => 2,
            'leave_type_id' => $leaveType->id,
            'reason' => 'Family event',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.attendances.bulk'), [
                'date' => '2026-12-10',
                'work_mode' => 'WFO',
                'user_ids' => [$employee->id],
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.manual'), [
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-11',
                'check_in_time' => '08:00',
                'check_out_time' => '17:00',
                'work_mode' => 'WFO',
            ])
            ->assertRedirect();

        $this->assertFalse(Attendance::where('user_id', $employee->id)->exists());
        $this->assertSame(2, (int) $leave->days);
    }

    public function test_bulk_and_manual_range_skip_national_holidays_and_off_days(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employee = User::factory()->create(['role_id' => $staffRole->id]);

        Holiday::create([
            'date' => '2026-12-25',
            'name' => 'Hari Raya Natal',
            'type' => 'national',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.attendances.bulk'), [
                'date' => '2026-12-25',
                'work_mode' => 'WFO',
                'user_ids' => [$employee->id],
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertFalse(Attendance::where('user_id', $employee->id)->exists());

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.manual'), [
                'user' => $employee->id,
                'start_date' => '2026-12-24',
                'end_date' => '2026-12-26',
                'check_in_time' => '08:00',
                'check_out_time' => '17:00',
                'work_mode' => 'WFO',
            ])
            ->assertRedirect();

        $this->assertTrue(Attendance::where('user_id', $employee->id)->whereDate('date', '2026-12-24')->exists());
        $this->assertFalse(Attendance::where('user_id', $employee->id)->whereDate('date', '2026-12-25')->exists());
        $this->assertFalse(Attendance::where('user_id', $employee->id)->whereDate('date', '2026-12-26')->exists());
    }

    public function test_attendance_recap_marks_approved_leave_status(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employee = User::factory()->create(['role_id' => $staffRole->id]);
        $leaveType = LeaveType::create(['name' => 'Cuti Tahunan', 'category' => 'cuti']);

        Leave::create([
            'user_id' => $employee->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-10',
            'days' => 1,
            'leave_type_id' => $leaveType->id,
            'reason' => 'Family event',
            'status' => 'approved',
        ]);

        Attendance::create([
            'user_id' => $employee->id,
            'date' => '2026-12-10',
            'check_in' => '08:00:00',
            'status' => 'valid',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.attendances.index', ['filter_type' => 'month', 'month' => '2026-12']))
            ->assertOk()
            ->assertSee('Cuti Tahunan');
    }

    public function test_bulk_attendance_only_applies_to_checked_employees(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employeeA = User::factory()->create(['role_id' => $staffRole->id]);
        $employeeB = User::factory()->create(['role_id' => $staffRole->id]);

        $this->actingAs($admin)
            ->get(route('admin.attendances.index'))
            ->assertOk()
            ->assertSee('bulk-employee-checkbox', false)
            ->assertSee('name="user_ids[]"', false);

        $this->actingAs($admin)
            ->post(route('admin.attendances.bulk'), [
                'date' => '2026-12-10',
                'work_mode' => 'WFH',
                'user_ids' => [$employeeA->id],
            ])
            ->assertRedirect();

        $this->assertTrue(Attendance::where('user_id', $employeeA->id)->whereDate('date', '2026-12-10')->exists());
        $this->assertFalse(Attendance::where('user_id', $employeeB->id)->whereDate('date', '2026-12-10')->exists());
    }

    public function test_admin_can_fill_manual_attendance_for_selected_employee_only(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employeeA = User::factory()->create(['role_id' => $staffRole->id]);
        $employeeB = User::factory()->create(['role_id' => $staffRole->id]);

        $this->actingAs($admin)
            ->post(route('admin.attendance-corrections.manual'), [
                'user' => $employeeA->id,
                'start_date' => '2026-12-04',
                'end_date' => '2026-12-04',
                'check_in_time' => '08:00',
                'check_out_time' => '17:00',
                'work_mode' => 'WFO',
            ])
            ->assertRedirect();

        $this->assertTrue(Attendance::where('user_id', $employeeA->id)->whereDate('date', '2026-12-04')->exists());
        $this->assertFalse(Attendance::where('user_id', $employeeB->id)->whereDate('date', '2026-12-04')->exists());
    }

    public function test_admin_can_add_and_edit_attendance_with_manual_date_and_times(): void
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $staffRole = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $employee = User::factory()->create(['role_id' => $staffRole->id]);

        $this->actingAs($admin)
            ->post(route('admin.attendances.store'), [
                'user' => $employee->id,
                'date' => '2026-12-03',
                'check_in_time' => '08:30',
                'check_out_time' => '17:00',
            ])
            ->assertRedirect();

        $attendance = Attendance::where('user_id', $employee->id)->firstOrFail();
        $this->assertSame('2026-12-03', $attendance->date->format('Y-m-d'));

        $this->actingAs($admin)
            ->put(route('admin.attendances.update', $attendance), [
                'date' => '2026-12-04',
                'check_in_time' => '08:00',
                'check_out_time' => '16:30',
                'status' => 'valid',
            ])
            ->assertRedirect();

        $attendance->refresh();
        $this->assertSame('2026-12-04', $attendance->date->format('Y-m-d'));
        $this->assertSame('08:00', \Carbon\Carbon::parse($attendance->check_in)->format('H:i'));
        $this->assertSame('16:30', \Carbon\Carbon::parse($attendance->check_out)->format('H:i'));
    }
}

<?php

use PHPUnit\Framework\TestCase;

class test_attendance_hrm_fixes extends TestCase
{
    private function read(string $path): string
    {
        $full = __DIR__.'/../'.$path;
        $this->assertFileExists($full);

        return file_get_contents($full);
    }

    public function test_sidebar_active_state_follows_spa_location(): void
    {
        $nav = $this->read('resources/views/components/nav-link.blade.php');
        $spa = $this->read('public/js/alpine-spa.js');

        $this->assertStringContainsString('$store.spa ? $store.spa.isActive', $nav);
        $this->assertStringNotContainsString('|| {{ $activeFlag }}', $nav);
        $this->assertStringContainsString("current.startsWith(target + '/')", $spa);
    }

    public function test_team_attendance_shows_profile_avatar(): void
    {
        $view = $this->read('resources/views/atasan/team-attendance/index.blade.php');

        $this->assertStringContainsString('@if($member->avatar_url)', $view);
        $this->assertStringContainsString('<img src="{{ $member->avatar_url }}"', $view);
    }

    public function test_verifikasi_leaves_shows_avatar_beside_name(): void
    {
        $view = $this->read('resources/views/verifikasi/leaves/index.blade.php');
        $cell = $this->read('resources/views/components/employee-cell.blade.php');

        $this->assertStringContainsString('<x-employee-cell :user="$leave->user" />', $view);
        $this->assertStringContainsString('$user->avatar_url', $cell);
        $this->assertStringContainsString('<img src="{{ $user->avatar_url }}"', $cell);
    }

    public function test_admin_attendances_replaces_work_mode_with_reason_and_notes(): void
    {
        $view = $this->read('resources/views/admin/attendances/index.blade.php');

        $this->assertStringContainsString("__('ui.reason')", $view);
        $this->assertStringContainsString("__('ui.notes')", $view);
        $this->assertStringContainsString('$attendance->attendanceReason?->name', $view);
        $this->assertStringContainsString('$attendance->notes', $view);
        $this->assertStringNotContainsString("data-label=\"{{ __('ui.work_mode') }}\"", $view);
        $this->assertStringNotContainsString('$attendance->modeLabel()', $view);
    }

    public function test_wfo_reason_is_removed_from_master_and_picker(): void
    {
        $installation = $this->read('app/Models/System/Installation.php');
        $camera = $this->read('resources/views/components/attendance-camera.blade.php');
        $adminAttendance = $this->read('app/Http/Controllers/Admin/AttendanceController.php');

        $this->assertStringNotContainsString("['WFO', 'WFH'", $installation);
        $this->assertStringContainsString("where('name', '!=', 'WFO')", $camera);
        $this->assertStringContainsString("\$data['work_mode'] !== 'WFO'", $adminAttendance);
        $this->assertStringContainsString("\$data['work_mode'] === 'WFO'", $adminAttendance);
    }

    public function test_checkout_reason_picker_uses_effective_work_mode(): void
    {
        $controller = $this->read('app/Http/Controllers/Karyawan/AttendanceController.php');
        $checkout = $this->read('resources/views/karyawan/attendance/check-out.blade.php');
        $camera = $this->read('resources/views/components/attendance-camera.blade.php');

        $this->assertStringContainsString("->workMode(\$user, Carbon::today())", $controller);
        $this->assertStringContainsString(':work-mode="$workMode"', $checkout);
        $this->assertStringContainsString("\$workMode = \$workMode ?? auth()->user()->work_mode;", $camera);
        $this->assertStringContainsString("const nonOfficeMode = WORK_MODE === 'WFH' || WORK_MODE === 'WFA';", $camera);
        $this->assertStringContainsString("const outsideOfficeZone = WORK_MODE === 'WFO' && OFFICE && distance !== null && distance > OFFICE.radius;", $camera);
    }

    public function test_wfh_wfa_checkout_direct_valid_with_reason_and_face_verification(): void
    {
        $service = $this->read('app/Services/AttendanceService.php');

        $this->assertSame(2, substr_count($service, '// WFH/WFA langsung valid tanpa menunggu approval'));
        $this->assertStringContainsString("AttendanceReason::whereKey(\$data['attendance_reason_id'])->where('is_active', true)->first()", $service);
        $this->assertStringContainsString("\$faceRequired = \$workMode === 'WFO' || empty(\$data['skip_face_verification']);", $service);
        $this->assertStringContainsString("if (\$this->faceService->isEnabled() && \$faceRequired)", $service);
        $this->assertStringNotContainsString("\$workMode !== 'WFH'", $service);
        $this->assertStringContainsString("'status' => 'pending',", $service);
    }

    public function test_history_action_is_single_view_button(): void
    {
        $view = $this->read('resources/views/karyawan/attendance/history.blade.php');

        $this->assertStringContainsString("route('karyawan.attendance.show', \$attendance)", $view);
        $this->assertStringContainsString("__('ui.view')", $view);
        $this->assertStringNotContainsString('x-data="{ open: false', $view);
        $this->assertStringNotContainsString('x-show="open"', $view);
    }

    public function test_sidebar_closes_offcanvas_after_menu_click(): void
    {
        $sidebar = $this->read('resources/views/components/sidebar.blade.php');

        $this->assertStringContainsString("@click=\"if (\$event.target.closest('a')) sidebarOpen = false\"", $sidebar);
        $this->assertStringContainsString('@click="moduleOpen = false; sidebarOpen = false"', $sidebar);
    }

    public function test_sidebar_dashboard_only_active_on_its_own_route(): void
    {
        $nav = $this->read('resources/views/components/nav-link.blade.php');
        $spa = $this->read('public/js/alpine-spa.js');
        $modules = $this->read('config/modules.php');

        $this->assertStringContainsString('$store.spa.isActive(\'{{ $href }}\', {{ $exactFlag }})', $nav);
        $this->assertStringContainsString('isActive(url, exact = false)', $spa);
        $this->assertStringContainsString("'route' => 'admin.hrm.dashboard'", $modules);
        $this->assertStringNotContainsString("'route' => 'modules.hrm', 'active' => ['modules.hrm', 'admin.hrm.dashboard']", $modules);
    }
}

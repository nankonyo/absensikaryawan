<?php

use PHPUnit\Framework\TestCase;

class test_leave_quota extends TestCase
{
    private function read(string $path): string
    {
        $full = __DIR__.'/../'.$path;
        $this->assertFileExists($full);

        return file_get_contents($full);
    }

    public function test_leave_quota_service_accumulates_unused_days(): void
    {
        $service = $this->read('app/Services/LeaveQuotaService.php');

        $this->assertStringContainsString('public function summary(User $user, ?int $year = null, ?int $excludeLeaveId = null): array', $service);
        $this->assertStringContainsString('$entitlement = $base + $carryIn;', $service);
        $this->assertStringContainsString('$carryIn = $remaining;', $service);
        $this->assertStringContainsString("whereHas('leaveType', fn (\$query) => \$query->where('deducts_quota', true))", $service);
        $this->assertStringContainsString("whereIn('status', ['pending', 'approved'])", $service);
    }

    public function test_leave_request_validates_remaining_quota_across_quota_types(): void
    {
        $controller = $this->read('app/Http/Controllers/Karyawan/LeaveController.php');

        $this->assertStringContainsString('LeaveQuotaService $leaveQuotaService', $controller);
        $this->assertStringContainsString('$summary = $this->leaveQuotaService->summary(auth()->user(), $year, $leave?->id);', $controller);
        $this->assertStringContainsString("if (\$days > \$summary['remaining'])", $controller);
        $this->assertStringNotContainsString("->where('leave_type_id', \$type->id)", $controller);
    }

    public function test_dashboards_show_remaining_annual_leave(): void
    {
        $karyawanController = $this->read('app/Http/Controllers/Karyawan/DashboardController.php');
        $atasanController = $this->read('app/Http/Controllers/Atasan/DashboardController.php');
        $karyawanView = $this->read('resources/views/karyawan/dashboard.blade.php');
        $atasanView = $this->read('resources/views/atasan/dashboard.blade.php');

        $this->assertStringContainsString('$leaveQuota = $this->leaveQuotaService->summary($user);', $karyawanController);
        $this->assertStringContainsString('$leaveQuota = $this->leaveQuotaService->summary($user);', $atasanController);
        $this->assertStringContainsString("__('ui.annual_leave_remaining')", $karyawanView);
        $this->assertStringContainsString("__('ui.annual_leave_remaining')", $atasanView);
        $this->assertStringContainsString("\$leaveQuota['remaining']", $karyawanView);
        $this->assertStringContainsString("\$leaveQuota['remaining']", $atasanView);
    }

    public function test_leave_form_shows_remaining_quota(): void
    {
        $create = $this->read('resources/views/karyawan/leave/create.blade.php');
        $edit = $this->read('resources/views/karyawan/leave/edit.blade.php');

        $this->assertStringContainsString('@isset($leaveQuota)', $create);
        $this->assertStringContainsString('@isset($leaveQuota)', $edit);
        $this->assertStringContainsString("\$leaveQuota['remaining']", $create);
        $this->assertStringContainsString("\$leaveQuota['remaining']", $edit);
    }

    public function test_leave_quota_translations_exist(): void
    {
        foreach (['id', 'en'] as $locale) {
            $lang = $this->read("lang/{$locale}/ui.php");

            $this->assertStringContainsString("'annual_leave_remaining' =>", $lang);
            $this->assertStringContainsString("'annual_leave_quota_summary' =>", $lang);
            $this->assertStringContainsString("'annual_leave_carry_in' =>", $lang);
        }
    }
}

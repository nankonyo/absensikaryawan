<?php

use PHPUnit\Framework\TestCase;

class test_admin_dashboard_modules extends TestCase
{
    private function read(string $path): string
    {
        $full = __DIR__.'/../'.$path;
        $this->assertFileExists($full);

        return file_get_contents($full);
    }

    public function test_admin_dashboard_renders_all_modules_overview(): void
    {
        $controller = $this->read('app/Http/Controllers/Admin/DashboardController.php');
        $view = $this->read('resources/views/admin/dashboard.blade.php');

        $this->assertStringContainsString('public function index()', $controller);
        $this->assertStringContainsString('public function hrm()', $controller);
        $this->assertStringContainsString("return view('admin.dashboard'", $controller);
        $this->assertStringContainsString('Dashboard Semua Modul', $view);
        $this->assertStringContainsString('$modules', $view);
    }

    public function test_hrm_dashboard_moved_to_hrm_admin_dashboard_route(): void
    {
        $routes = $this->read('routes/web.php');
        $moduleController = $this->read('app/Http/Controllers/ModuleController.php');

        $this->assertStringContainsString("Route::get('/admin/dashboard', [App\\Http\\Controllers\\Admin\\DashboardController::class, 'index'])->name('dashboard');", $routes);
        $this->assertStringContainsString("Route::get('/hrm/admin/dashboard', [App\\Http\\Controllers\\Admin\\DashboardController::class, 'hrm'])->name('hrm.dashboard');", $routes);
        $this->assertStringContainsString("return redirect()->route('admin.hrm.dashboard');", $moduleController);
    }

    public function test_hrm_dashboard_view_exists(): void
    {
        $view = $this->read('resources/views/admin/hrm-dashboard.blade.php');

        $this->assertStringContainsString('$totalKaryawan', $view);
        $this->assertStringContainsString('$last7Days', $view);
    }
}

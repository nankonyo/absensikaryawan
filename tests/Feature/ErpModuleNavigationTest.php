<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpModuleNavigationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_module_drawer_lists_every_registered_module(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Pilih Modul')
            ->assertSee('HRM')
            ->assertSee('Project Management')
            ->assertSee('General Setting')
            ->assertSee('Manajemen Aset')
            ->assertSee('Logistik &amp; Surat Jalan', false)
            ->assertSee('Keuangan &amp; Tagihan', false)
            ->assertSee('Analitik &amp; Laporan', false)
            ->assertSee('Penjelasan Aplikasi');

        foreach (['asset', 'logistics', 'correspondence', 'procurement', 'finance', 'crm', 'contract', 'helpdesk', 'payroll', 'resource', 'approval', 'analytics'] as $module) {
            $response->assertSee(url($module), false);
        }
    }

    public function test_application_guide_pages_render(): void
    {
        $this->actingAs($this->admin)->get(url('/guide'))
            ->assertOk()
            ->assertSee('Cara Kerja Aplikasi')
            ->assertSee('Diagram Alur Verifikasi / Approval')
            ->assertSee('Role & Tanggung Jawab', false);

        $this->actingAs($this->admin)->get(url('/guide/steps'))
            ->assertOk()
            ->assertSee('Langkah Klik di Aplikasi')
            ->assertSee('Manajemen Aset')
            ->assertSee('Isi / Lakukan');

        $this->actingAs($this->admin)->get(url('/guide/mobile'))
            ->assertOk()
            ->assertSee('Panduan Aplikasi Mobile')
            ->assertSee('Langkah Penggunaan Mobile');
    }

    public function test_hrm_module_uses_hrm_urls_and_its_own_sidebar(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.attendances.index'));

        $response->assertOk()
            ->assertSee(url('/hrm/admin/attendances'), false)
            ->assertSee('Rekap Presensi')
            ->assertSee('Presensi Tim')
            ->assertSee('Modul');
    }

    public function test_project_management_module_has_its_own_menu(): void
    {
        $response = $this->actingAs($this->admin)->get(route('internal.projects.index'));

        $response->assertOk()
            ->assertSee(url('/project-management/projects'), false)
            ->assertSee('Dashboard Project')
            ->assertSee('Kanban')
            ->assertSee('Gantt');
    }

    public function test_general_setting_module_has_its_own_menu(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));

        $response->assertOk()
            ->assertSee(url('/general-setting/users'), false)
            ->assertSee('Data Master')
            ->assertSee('Akses &amp; Organisasi', false)
            ->assertSee('Role');
    }

    public function test_erp_module_dashboard_and_pages_are_reachable(): void
    {
        $this->actingAs($this->admin)
            ->get(url('/asset'))
            ->assertOk()
            ->assertSee('Manajemen Aset')
            ->assertSee('MVP Aktif');

        $this->actingAs($this->admin)
            ->get(url('/asset/assets'))
            ->assertOk()
            ->assertSee('Data Aset')
            ->assertSee('Tambah Aset');
    }

    public function test_unknown_root_path_is_not_treated_as_a_module(): void
    {
        $this->actingAs($this->admin)
            ->get('/tidak-ada-modul-ini')
            ->assertNotFound();
    }
}

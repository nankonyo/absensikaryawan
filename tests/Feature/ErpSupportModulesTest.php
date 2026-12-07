<?php

namespace Tests\Feature;

use App\Models\Erp\ErpTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpSupportModulesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_helpdesk_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/helpdesk/tickets/create'))
            ->assertOk()
            ->assertSee('Batas SLA')
            ->assertSee('Engineer')
            ->assertDontSee('Ref. Tiket');

        $this->actingAs($this->admin)->get(url('/helpdesk/visits/create'))
            ->assertOk()
            ->assertSee('Ref. Tiket')
            ->assertSee('Teknisi');

        $this->actingAs($this->admin)->get(url('/helpdesk/kb/create'))
            ->assertOk()
            ->assertSee('Solusi')
            ->assertSee('Tags');

        $this->actingAs($this->admin)->get(url('/helpdesk/sla/create'))
            ->assertOk()
            ->assertSee('Response (jam)')
            ->assertSee('Resolusi (jam)');

        $this->actingAs($this->admin)->get(url('/helpdesk/team/create'))
            ->assertOk()
            ->assertSee('Role')
            ->assertSee('Email');
    }

    public function test_payroll_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/payroll/periods/create'))
            ->assertOk()
            ->assertSee('Periode')
            ->assertDontSee('Gaji Pokok');

        $this->actingAs($this->admin)->get(url('/payroll/salaries/create'))
            ->assertOk()
            ->assertSee('Gaji Pokok')
            ->assertSee('Tunjangan');

        $this->actingAs($this->admin)->get(url('/payroll/overtime/create'))
            ->assertOk()
            ->assertSee('Jam')
            ->assertSee('Alasan');

        $this->actingAs($this->admin)->get(url('/payroll/claims/create'))
            ->assertOk()
            ->assertSee('Jenis Klaim')
            ->assertSee('Jumlah');

        $this->actingAs($this->admin)->get(url('/payroll/payslips/create'))
            ->assertOk()
            ->assertSee('Gaji Bersih')
            ->assertSee('Tanggal Generate');

        $this->actingAs($this->admin)->get(url('/payroll/transfers/create'))
            ->assertOk()
            ->assertSee('Rekening Bank')
            ->assertSee('Total Transfer');
    }

    public function test_resource_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/resource/timesheets/create'))
            ->assertOk()
            ->assertSee('Billable')
            ->assertDontSee('Total Jam');

        $this->actingAs($this->admin)->get(url('/resource/approvals/create'))
            ->assertOk()
            ->assertSee('Total Jam')
            ->assertSee('Periode');

        $this->actingAs($this->admin)->get(url('/resource/allocations/create'))
            ->assertOk()
            ->assertSee('Alokasi (%)')
            ->assertSee('Role');

        $this->actingAs($this->admin)->get(url('/resource/capacity/create'))
            ->assertOk()
            ->assertSee('Jam Tersedia')
            ->assertSee('Jam Terpakai');

        $this->actingAs($this->admin)->get(url('/resource/utilization/create'))
            ->assertOk()
            ->assertSee('Jam Billable')
            ->assertSee('Utilisasi (%)');
    }

    public function test_approval_submenus_have_distinct_forms(): void
    {
        $this->actingAs($this->admin)->get(url('/approval/inbox/create'))
            ->assertOk()
            ->assertSee('Approver')
            ->assertSee('Nilai');

        $this->actingAs($this->admin)->get(url('/approval/requests/create'))
            ->assertOk()
            ->assertSee('Modul Asal')
            ->assertSee('Keputusan');

        $this->actingAs($this->admin)->get(url('/approval/history/create'))
            ->assertOk()
            ->assertSee('Waktu Aksi')
            ->assertSee('Keputusan');

        $this->actingAs($this->admin)->get(url('/approval/delegations/create'))
            ->assertOk()
            ->assertSee('Kepada')
            ->assertSee('Mulai');

        $this->actingAs($this->admin)->get(url('/approval/workflows/create'))
            ->assertOk()
            ->assertSee('Role Approver')
            ->assertSee('Nominal Min');
    }

    public function test_helpdesk_records_are_isolated_per_submenu(): void
    {
        ErpTicket::create([
            'code' => 'HLP-TICK-202612-9999',
            'subject' => 'Tiket Unik Helpdesk',
            'status' => 'open',
        ]);

        $this->actingAs($this->admin)->get(url('/helpdesk/tickets'))
            ->assertOk()
            ->assertSee('Tiket Unik Helpdesk');

        $this->actingAs($this->admin)->get(url('/helpdesk/visits'))
            ->assertOk()
            ->assertDontSee('Tiket Unik Helpdesk');
    }
}

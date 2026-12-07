<?php

namespace Tests\Feature;

use App\Models\Erp\ErpApprovalRequest;
use App\Models\Erp\ErpAsset;
use App\Models\Erp\ErpContract;
use App\Models\Erp\ErpCrmRecord;
use App\Models\Erp\ErpDeliveryRequest;
use App\Models\Erp\ErpOutgoingLetter;
use App\Models\Erp\ErpPurchaseRequest;
use App\Models\Erp\ErpInvoice;
use App\Models\Erp\ErpLetter;
use App\Models\Erp\ErpPayrollRecord;
use App\Models\Erp\ErpPurchaseOrder;
use App\Models\Erp\ErpTicket;
use App\Models\Erp\ErpTimesheet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpModulesSmokeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private array $modules = [
        'asset' => ['assets', 'registration', 'mutations', 'maintenance', 'licenses', 'opname', 'disposal', 'master', 'reports'],
        'logistics' => ['requests', 'delivery-orders', 'bast', 'returns', 'tracking', 'master', 'reports'],
        'correspondence' => ['outgoing', 'incoming', 'regional', 'dispositions', 'templates', 'archive', 'reports'],
        'procurement' => ['requests', 'rfq', 'purchase-orders', 'receipts', 'invoices', 'vendors', 'vendor-evaluations', 'reports'],
        'finance' => ['invoices', 'receivables', 'payments', 'cash-bank', 'expenses', 'reimbursements', 'tax', 'reports'],
        'crm' => ['clients', 'leads', 'opportunities', 'activities', 'quotations', 'targets', 'reports'],
        'contract' => ['contracts', 'addendums', 'milestones', 'guarantees', 'obligations', 'reports'],
        'helpdesk' => ['tickets', 'visits', 'kb', 'sla', 'team', 'reports'],
        'payroll' => ['periods', 'salaries', 'overtime', 'claims', 'payslips', 'transfers', 'reports'],
        'resource' => ['timesheets', 'approvals', 'allocations', 'capacity', 'utilization', 'reports'],
        'approval' => ['inbox', 'requests', 'history', 'delegations', 'workflows', 'reports'],
    ];

    private array $readonly = [
        'asset' => ['reports'],
        'logistics' => ['reports'],
        'correspondence' => ['reports'],
        'procurement' => ['reports'],
        'finance' => ['reports'],
        'crm' => ['reports'],
        'contract' => ['reports'],
        'helpdesk' => ['reports'],
        'payroll' => ['reports'],
        'resource' => ['reports'],
        'approval' => ['reports'],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_all_module_dashboards_and_pages_can_be_opened(): void
    {
        foreach (array_keys($this->modules) as $module) {
            $this->actingAs($this->admin)->get(url($module))->assertOk();
        }

        foreach ($this->modules as $module => $pages) {
            foreach ($pages as $page) {
                $this->actingAs($this->admin)
                    ->get(url($module.'/'.$page))
                    ->assertOk();

                if (! in_array($page, $this->readonly[$module], true)) {
                    $this->actingAs($this->admin)
                        ->get(url($module.'/'.$page.'/create'))
                        ->assertOk();
                }
            }
        }
    }

    public function test_crud_cycle_works_for_each_module(): void
    {
        $cases = [
            'asset' => ['assets', ErpAsset::class, ['name' => 'Laptop Uji', 'status' => 'draft']],
            'logistics' => ['requests', ErpDeliveryRequest::class, ['title' => 'Permintaan Uji', 'status' => 'draft']],
            'correspondence' => ['outgoing', ErpOutgoingLetter::class, ['subject' => 'Surat Uji', 'status' => 'draft']],
            'procurement' => ['requests', ErpPurchaseRequest::class, ['title' => 'PR Uji', 'status' => 'draft']],
            'finance' => ['invoices', ErpInvoice::class, ['title' => 'Invoice Uji', 'status' => 'draft']],
            'crm' => ['clients', ErpCrmRecord::class, ['name' => 'Klien Uji', 'status' => 'draft']],
            'contract' => ['contracts', ErpContract::class, ['title' => 'Kontrak Uji', 'status' => 'draft']],
            'helpdesk' => ['tickets', ErpTicket::class, ['subject' => 'Tiket Uji', 'status' => 'new']],
            'payroll' => ['periods', ErpPayrollRecord::class, ['title' => 'Payroll Uji', 'status' => 'draft']],
            'resource' => ['timesheets', ErpTimesheet::class, ['title' => 'Timesheet Uji', 'status' => 'draft']],
            'approval' => ['inbox', ErpApprovalRequest::class, ['title' => 'Approval Uji', 'status' => 'draft']],
        ];

        foreach ($cases as $module => [$page, $model, $payload]) {
            $response = $this->actingAs($this->admin)->post(url($module.'/'.$page), $payload);
            $response->assertRedirect();

            $record = $model::query()->latest('id')->firstOrFail();

            $this->actingAs($this->admin)
                ->get(url($module.'/'.$page.'/'.$record->id))
                ->assertOk();

            $this->actingAs($this->admin)
                ->get(url($module.'/'.$page.'/'.$record->id.'/edit'))
                ->assertOk();

            $newStatus = match ($module) {
                'helpdesk' => 'resolved',
                'crm' => 'won',
                default => 'approved',
            };

            $this->actingAs($this->admin)
                ->put(url($module.'/'.$page.'/'.$record->id), ['status' => $newStatus] + $payload)
                ->assertRedirect();

            $this->assertEquals($newStatus, $record->fresh()->status);

            $this->actingAs($this->admin)
                ->delete(url($module.'/'.$page.'/'.$record->id))
                ->assertRedirect();

            $this->assertSoftDeleted($record->getTable(), ['id' => $record->id]);
        }
    }

    public function test_analytics_dashboard_and_pages_can_be_opened(): void
    {
        $this->actingAs($this->admin)->get(url('analytics'))->assertOk();

        foreach (['projects', 'finance', 'crm', 'assets', 'helpdesk', 'hr', 'scheduled-reports'] as $page) {
            $this->actingAs($this->admin)
                ->get(url('analytics/'.$page))
                ->assertOk();
        }
    }

}

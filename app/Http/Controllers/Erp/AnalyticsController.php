<?php

namespace App\Http\Controllers\Erp;

use App\Http\Controllers\Controller;
use App\Models\Erp\ErpAsset;
use App\Models\Erp\ErpContract;
use App\Models\Erp\ErpCrmRecord;
use App\Models\Erp\ErpInvoice;
use App\Models\Erp\ErpPayrollRecord;
use App\Models\Erp\ErpTicket;
use App\Models\Erp\ErpTimesheet;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    protected array $domains = [
        'projects' => ['label' => 'Proyek & Profitabilitas', 'description' => 'Kontrak, milestone, dan nilai proyek.', 'models' => [ErpContract::class]],
        'finance' => ['label' => 'Keuangan', 'description' => 'Invoice, piutang, dan pembayaran.', 'models' => [ErpInvoice::class]],
        'crm' => ['label' => 'CRM', 'description' => 'Klien, lead, dan peluang.', 'models' => [ErpCrmRecord::class]],
        'assets' => ['label' => 'Aset', 'description' => 'Inventaris dan status aset.', 'models' => [ErpAsset::class]],
        'helpdesk' => ['label' => 'Helpdesk', 'description' => 'Tiket, prioritas, dan SLA.', 'models' => [ErpTicket::class]],
        'hr' => ['label' => 'SDM', 'description' => 'Payroll dan utilisasi konsultan.', 'models' => [ErpPayrollRecord::class, ErpTimesheet::class]],
        'scheduled-reports' => ['label' => 'Laporan Terjadwal', 'description' => 'Ringkasan seluruh data ERP.', 'models' => []],
    ];

    public function dashboard()
    {
        $summary = [];
        $grandTotal = 0;

        foreach ($this->domains as $key => $domain) {
            $total = 0;

            foreach ($domain['models'] as $model) {
                $total += $model::count();
            }

            $summary[$key] = $domain + ['total' => $total];
            $grandTotal += $total;
        }

        return view('erp.analytics', [
            'moduleKey' => 'analytics',
            'module' => \App\Support\Module::module('analytics'),
            'domains' => $summary,
            'grandTotal' => $grandTotal,
            'activePage' => null,
        ]);
    }

    public function page(string $page)
    {
        abort_unless(isset($this->domains[$page]), 404);

        $domain = $this->domains[$page];
        $statusCounts = [];
        $total = 0;

        foreach ($domain['models'] as $model) {
            $total += $model::count();

            $counts = $model::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

            foreach ($counts as $status => $count) {
                $statusCounts[$status] = ($statusCounts[$status] ?? 0) + $count;
            }
        }

        return view('erp.analytics', [
            'moduleKey' => 'analytics',
            'module' => \App\Support\Module::module('analytics'),
            'domains' => $this->domains,
            'grandTotal' => $this->grandTotal(),
            'activePage' => $page,
            'activeDomain' => $domain,
            'statusCounts' => $statusCounts,
            'total' => $total,
        ]);
    }

    protected function grandTotal(): int
    {
        $total = 0;

        foreach ($this->domains as $domain) {
            foreach ($domain['models'] as $model) {
                $total += $model::count();
            }
        }

        return $total;
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Erp\ApprovalController;
use App\Http\Controllers\Erp\AssetController;
use App\Http\Controllers\Erp\ContractController;
use App\Http\Controllers\Erp\CorrespondenceController;
use App\Http\Controllers\Erp\CrmController;
use App\Http\Controllers\Erp\FinanceController;
use App\Http\Controllers\Erp\HelpdeskController;
use App\Http\Controllers\Erp\LogisticsController;
use App\Http\Controllers\Erp\PayrollController;
use App\Http\Controllers\Erp\ProcurementController;
use App\Http\Controllers\Erp\ResourceController;
use App\Models\Erp\ErpAsset;
use App\Models\Erp\ErpContract;
use App\Models\Erp\ErpCrmRecord;
use App\Models\Erp\ErpInvoice;
use App\Models\Erp\ErpPayrollRecord;
use App\Models\Erp\ErpTicket;
use App\Models\Erp\ErpTimesheet;
use App\Support\Module;
use Illuminate\Http\Request;

class ErpMobileController extends Controller
{
    private array $controllers = [
        'asset' => AssetController::class,
        'logistics' => LogisticsController::class,
        'correspondence' => CorrespondenceController::class,
        'procurement' => ProcurementController::class,
        'finance' => FinanceController::class,
        'crm' => CrmController::class,
        'contract' => ContractController::class,
        'helpdesk' => HelpdeskController::class,
        'payroll' => PayrollController::class,
        'resource' => ResourceController::class,
        'approval' => ApprovalController::class,
    ];

    private array $analyticsDomains = [
        'overview' => ['label' => 'Dashboard Eksekutif', 'models' => []],
        'projects' => ['label' => 'Proyek & Profitabilitas', 'models' => [ErpContract::class]],
        'finance' => ['label' => 'Keuangan', 'models' => [ErpInvoice::class]],
        'crm' => ['label' => 'CRM', 'models' => [ErpCrmRecord::class]],
        'assets' => ['label' => 'Aset', 'models' => [ErpAsset::class]],
        'helpdesk' => ['label' => 'Helpdesk', 'models' => [ErpTicket::class]],
        'hr' => ['label' => 'SDM', 'models' => [ErpPayrollRecord::class, ErpTimesheet::class]],
        'scheduled-reports' => ['label' => 'Laporan Terjadwal', 'models' => []],
    ];

    public function modules()
    {
        $items = [];

        foreach ($this->controllers as $key => $class) {
            $meta = app($class)->moduleMeta();
            $items[] = [
                'key' => $key,
                'label' => $meta['label'],
                'description' => $meta['description'],
                'color' => $meta['color'],
                'pages' => $meta['pages'],
            ];
        }

        $analytics = Module::module('analytics') ?? [];

        $items[] = [
            'key' => 'analytics',
            'label' => $analytics['label'] ?? 'Analitik & Laporan',
            'description' => $analytics['description'] ?? 'Ringkasan lintas modul.',
            'color' => $analytics['color'] ?? '#0f766e',
            'pages' => collect($this->analyticsDomains)->map(fn ($domain, $key) => [
                'key' => $key,
                'title' => $domain['label'],
                'singular' => 'Ringkasan',
                'readonly' => true,
            ])->values()->all(),
        ];

        return response()->json(['data' => $items]);
    }

    public function module(string $module)
    {
        if ($module === 'analytics') {
            return response()->json([
                'data' => [
                    'key' => 'analytics',
                    'label' => Module::module('analytics')['label'] ?? 'Analitik & Laporan',
                    'description' => Module::module('analytics')['description'] ?? '',
                    'color' => Module::module('analytics')['color'] ?? '#0f766e',
                    'pages' => collect($this->analyticsDomains)->map(fn ($domain, $key) => [
                        'key' => $key,
                        'title' => $domain['label'],
                        'singular' => 'Ringkasan',
                        'readonly' => true,
                    ])->values()->all(),
                    'summary' => [
                        'page_counts' => collect($this->analyticsDomains)->map(fn ($domain, $key) => $key === 'scheduled-reports' ? 0 : $this->domainTotal($key))->all(),
                        'status_counts' => [],
                        'total' => $this->grandTotal(),
                    ],
                ],
            ]);
        }

        $controller = $this->controller($module);

        return response()->json([
            'data' => array_merge($controller->moduleMeta(), ['summary' => $controller->summaryForApi()]),
        ]);
    }

    public function page(Request $request, string $module, string $page)
    {
        if ($module === 'analytics') {
            return response()->json(['data' => $this->analyticsPage($page)]);
        }

        $controller = $this->controller($module);

        return response()->json(['data' => $controller->listForApi($request, $page)]);
    }

    public function record(string $module, string $page, int $id)
    {
        $controller = $this->controller($module);

        return response()->json(['data' => $controller->detailForApi($page, $id)]);
    }

    public function guide()
    {
        return response()->json(['data' => config('guide')]);
    }

    public function analytics()
    {
        return response()->json(['data' => $this->analyticsPage('overview')]);
    }

    private function controller(string $module)
    {
        abort_unless(isset($this->controllers[$module]), 404);

        return app($this->controllers[$module]);
    }

    private function analyticsPage(string $page): array
    {
        abort_unless(isset($this->analyticsDomains[$page]), 404);

        $domain = $this->analyticsDomains[$page];

        if ($page === 'overview' || $domain['models'] === []) {
            return [
                'title' => $domain['label'],
                'total' => $this->grandTotal(),
                'status_counts' => $this->statusCounts($this->allModels()),
                'domains' => collect($this->analyticsDomains)->map(fn ($item, $key) => [
                    'key' => $key,
                    'label' => $item['label'],
                    'total' => $key === 'scheduled-reports' ? 0 : $this->domainTotal($key),
                ])->values()->all(),
            ];
        }

        return [
            'title' => $domain['label'],
            'total' => $this->domainTotal($page),
            'status_counts' => $this->statusCounts($domain['models']),
        ];
    }

    private function domainTotal(string $page): int
    {
        $total = 0;

        foreach ($this->analyticsDomains[$page]['models'] ?? [] as $model) {
            $total += $model::count();
        }

        return $total;
    }

    private function grandTotal(): int
    {
        $total = 0;

        foreach ($this->controllers as $class) {
            $total += app($class)->summaryForApi()['total'];
        }

        return $total;
    }

    private function allModels(): array
    {
        $models = [];

        foreach ($this->analyticsDomains as $domain) {
            foreach ($domain['models'] as $model) {
                $models[] = $model;
            }
        }

        return array_values(array_unique($models));
    }

    private function statusCounts(array $models): array
    {
        $counts = [];

        foreach ($models as $model) {
            $rows = $model::select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

            foreach ($rows as $status => $total) {
                $counts[$status] = ($counts[$status] ?? 0) + $total;
            }
        }

        return $counts;
    }
}

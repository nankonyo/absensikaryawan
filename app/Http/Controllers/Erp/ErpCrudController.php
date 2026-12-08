<?php

namespace App\Http\Controllers\Erp;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class ErpCrudController extends Controller
{
    protected string $moduleKey;

    protected string $modelClass;

    protected string $titleColumn = 'title';

    /** @var array<string, array<string, mixed>> */
    protected array $pages = [];

    /** @var array<string, string> */
    protected array $statuses = [
        'draft' => 'Draft',
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'in_progress' => 'Diproses',
        'waiting' => 'Menunggu',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected function module(): array
    {
        return \App\Support\Module::module($this->moduleKey) ?? [
            'label' => Str::headline($this->moduleKey),
            'description' => '',
            'icon' => [],
            'color' => '#334155',
        ];
    }

    protected function pageConfig(string $page): array
    {
        abort_unless(isset($this->pages[$page]), 404);

        return $this->pages[$page] + [
            'kind' => $page,
            'title' => Str::headline($page),
            'singular' => Str::headline($page),
            'readonly' => false,
        ];
    }

    protected function isReadonly(string $page): bool
    {
        return (bool) ($this->pageConfig($page)['readonly'] ?? false);
    }

    /** @return array<string, array<string, mixed>> */
    protected function fields(): array
    {
        return array_merge([
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => $this->statuses, 'table' => true, 'required' => true],
            'notes' => ['label' => 'Catatan', 'type' => 'textarea', 'rows' => 3],
        ], $this->additionalFields());
    }

    /** @return array<string, array<string, mixed>> */
    protected function additionalFields(): array
    {
        return [];
    }

    protected function newModel(): Model
    {
        $class = $this->modelClass;

        return new $class();
    }

    protected function modelFor(string $page): string
    {
        return $this->modelClass;
    }

    protected function dashboardModel(): string
    {
        return $this->modelClass;
    }

    protected function titleColumnFor(string $page): string
    {
        return $this->titleColumn;
    }

    /** @return array<string, array<string, mixed>> */
    protected function fieldsFor(string $page): array
    {
        return $this->fields();
    }

    protected function usesKindColumn(string $page): bool
    {
        return true;
    }

    protected function query(string $page)
    {
        $class = $this->modelFor($page);
        $query = $class::query();

        if ($this->usesKindColumn($page)) {
            $query->where('kind', $this->pageConfig($page)['kind']);
        }

        return $query;
    }

    protected function queryFor(string $page)
    {
        return $this->query($page);
    }

    protected function findRecord(string $page, int $id): Model
    {
        return $this->queryFor($page)->findOrFail($id);
    }

    protected function viewData(string $page, array $extra = []): array
    {
        return array_merge([
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'page' => $page,
            'pageConfig' => $this->pageConfig($page),
            'fields' => $this->fieldsFor($page),
            'statuses' => $this->statuses,
            'isReadonly' => $this->isReadonly($page),
        ], $extra);
    }

    public function dashboard()
    {
        $pageCounts = [];

        foreach ($this->pages as $page => $config) {
            $class = $this->modelFor($page);
            $model = new $class();

            if (! Schema::hasTable($model->getTable())) {
                $pageCounts[$page] = 0;

                continue;
            }

            $query = $class::query();

            if ($this->usesKindColumn($page)) {
                $query->where('kind', $config['kind'] ?? $page);
            }

            $pageCounts[$page] = $query->count();
        }

        $dashboardClass = $this->dashboardModel();
        $dashboardModel = new $dashboardClass();

        if (Schema::hasTable($dashboardModel->getTable())) {
            $statusCounts = $dashboardClass::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

            $recent = $dashboardClass::latest('id')->limit(6)->get();
        } else {
            $statusCounts = [];
            $recent = collect();
        }

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => array_sum($pageCounts),
            'recent' => $recent,
            'titleColumn' => $this->titleColumnFor(array_key_first($this->pages) ?? ''),
        ]);
    }

    public function index(Request $request, string $page)
    {
        abort_unless(isset($this->pages[$page]), 404);

        if ($this->isReadonly($page)) {
            return $this->report($page);
        }

        $titleColumn = $this->titleColumnFor($page);
        $query = $this->queryFor($page);

        if ($q = trim((string) $request->input('q', ''))) {
            $query->where(function ($w) use ($q, $titleColumn) {
                $w->where('code', 'like', '%'.$q.'%')
                    ->orWhere($titleColumn, 'like', '%'.$q.'%');
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $perPage = in_array($request->integer('per_page'), [10, 15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 10;

        return view('erp.index', $this->viewData($page, [
            'records' => $query->latest('id')->paginate($perPage)->withQueryString(),
            'titleColumn' => $titleColumn,
        ]));
    }

    protected function report(string $page)
    {
        $class = $this->dashboardModel();
        $model = new $class();

        if (Schema::hasTable($model->getTable())) {
            $statusCounts = $class::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

            $recent = $class::latest('id')->limit(10)->get();
        } else {
            $statusCounts = [];
            $recent = collect();
        }

        $kindCounts = [];

        foreach ($this->pages as $key => $config) {
            if ($key === $page) {
                continue;
            }

            $model = $this->modelFor($key);
            $instance = new $model();

            if (! Schema::hasTable($instance->getTable())) {
                $kindCounts[$key] = 0;

                continue;
            }

            $query = $model::query();

            if ($this->usesKindColumn($key)) {
                $query->where('kind', $config['kind'] ?? $key);
            }

            $kindCounts[$key] = $query->count();
        }

        return view('erp.report', $this->viewData($page, [
            'statusCounts' => $statusCounts,
            'kindCounts' => $kindCounts,
            'pages' => $this->pages,
            'recent' => $recent,
            'titleColumn' => $this->titleColumnFor($page),
        ]));
    }

    public function create(string $page)
    {
        $this->guardWritable($page);

        return view('erp.form', $this->viewData($page, [
            'record' => null,
        ]));
    }

    public function store(Request $request, string $page)
    {
        $this->guardWritable($page);

        $data = $this->prepareData($this->validatedData($request, $page), $page);

        if ($this->usesKindColumn($page)) {
            $data['kind'] = $this->pageConfig($page)['kind'];
        }

        $data['code'] = $this->generateCode($page);
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $class = $this->modelFor($page);
        $record = $class::create($data);

        AuditLog::log('created', $class, $record->id, null, $record->toArray());
        $this->notifyRecord($record, $page);

        return redirect()
            ->route('erp.'.$this->moduleKey.'.show', ['page' => $page, 'id' => $record->id])
            ->with('success', $this->pageConfig($page)['singular'].' berhasil dibuat.');
    }

    public function show(string $page, int $id)
    {
        $record = $this->findRecord($page, $id);

        return view('erp.show', $this->viewData($page, [
            'record' => $record,
            'titleColumn' => $this->titleColumnFor($page),
        ]));
    }

    public function edit(string $page, int $id)
    {
        $this->guardWritable($page);
        $record = $this->findRecord($page, $id);

        return view('erp.form', $this->viewData($page, [
            'record' => $record,
        ]));
    }

    public function update(Request $request, string $page, int $id)
    {
        $this->guardWritable($page);
        $record = $this->findRecord($page, $id);

        $old = $record->toArray();
        $data = $this->prepareData($this->validatedData($request, $page, $record), $page);
        $data['updated_by'] = auth()->id();

        $record->update($data);

        AuditLog::log('updated', $record::class, $record->id, $old, $record->fresh()->toArray());
        $this->notifyRecord($record->fresh(), $page);

        return redirect()
            ->route('erp.'.$this->moduleKey.'.show', ['page' => $page, 'id' => $record->id])
            ->with('success', $this->pageConfig($page)['singular'].' berhasil diperbarui.');
    }

    public function destroy(string $page, int $id)
    {
        $this->guardWritable($page);
        $record = $this->findRecord($page, $id);

        AuditLog::log('deleted', $record::class, $record->id, $record->toArray(), null);
        $record->delete();

        return redirect()
            ->route('erp.'.$this->moduleKey.'.index', ['page' => $page])
            ->with('success', $this->pageConfig($page)['singular'].' berhasil dihapus.');
    }

    public function export(Request $request, string $page)
    {
        abort_unless(isset($this->pages[$page]), 404);

        $titleColumn = $this->titleColumnFor($page);
        $query = $this->queryFor($page);

        if ($q = trim((string) $request->input('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('code', 'like', '%'.$q.'%')
                    ->orWhere($titleColumn, 'like', '%'.$q.'%');
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $records = $query->latest('id')->get();
        $fields = collect($this->fieldsFor($page))->filter(fn ($field) => $field['table'] ?? false);
        $filename = $this->moduleKey.'-'.$page.'-'.now()->format('YmdHis').'.csv';

        return response()->streamDownload(function () use ($records, $fields) {
            $out = fopen('php://output', 'w');
            fputcsv($out, array_merge(['Kode'], $fields->map(fn ($f) => $f['label'])->values()->all(), ['Status', 'Dibuat']));

            foreach ($records as $record) {
                $row = [$record->code];

                foreach ($fields as $name => $field) {
                    $row[] = $this->displayValue($record, $name, $field);
                }

                $row[] = $this->statuses[$record->status] ?? $record->status;
                $row[] = optional($record->created_at)->format('Y-m-d H:i');

                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function guardWritable(string $page): void
    {
        abort_if($this->isReadonly($page), 403);
    }


    protected function notifyRecord(Model $record, string $page): void
    {
        $status = $record->status ?? null;

        if (! $status || ! in_array($status, ['submitted', 'pending', 'waiting_approval', 'approved', 'rejected', 'resolved', 'open', 'in_progress'], true)) {
            return;
        }

        $title = ($this->module()['label'] ?? $this->moduleKey).' • '.($this->pageConfig($page)['title'] ?? $page);
        $name = $record->{$this->titleColumnFor($page)} ?? ($record->code ?? 'Data');
        $message = $name.' berstatus '.($this->statuses[$status] ?? $status);
        $url = route('erp.'.$this->moduleKey.'.show', ['page' => $page, 'id' => $record->id]);

        \App\Services\AppNotificationService::sendToRoles(
            ['admin', 'direksi'],
            $title,
            $message,
            $url,
            $status,
            auth()->id()
        );
    }

    protected function prepareData(array $data, string $page): array
    {
        return $data;
    }

    protected function validatedData(Request $request, string $page, ?Model $record = null): array
    {
        $rules = [];
        $fields = $this->fieldsFor($page);

        foreach ($fields as $name => $field) {
            $rule = [($field['required'] ?? false) ? 'required' : 'nullable'];
            $type = $field['type'] ?? 'text';

            $rule[] = match ($type) {
                'number', 'currency' => 'numeric',
                'date' => 'date',
                'email' => 'email',
                'checkbox' => 'boolean',
                'file' => 'file|max:5120',
                default => 'string',
            };

            if ($type === 'select' && ! empty($field['options'])) {
                $rule[] = Rule::in(array_keys($field['options']));
            }

            $rules[$name] = $rule;
        }

        $data = $request->validate($rules);

        foreach ($fields as $name => $field) {
            $type = $field['type'] ?? 'text';

            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }

            if ($type === 'file') {
                if ($request->hasFile($name)) {
                    $data[$name] = $request->file($name)->store('erp/'.$this->moduleKey, 'public');
                } else {
                    unset($data[$name]);
                }
            }
        }

        return $data;
    }

    protected function generateCode(string $page): string
    {
        $kind = $this->pageConfig($page)['kind'];
        $class = $this->modelFor($page);
        $countQuery = $class::withTrashed();

        if ($this->usesKindColumn($page)) {
            $countQuery->where('kind', $kind);
        }

        $count = $countQuery->count() + 1;
        $prefix = strtoupper(substr(preg_replace('/[^a-z]/i', '', $this->moduleKey), 0, 3));

        return $prefix.'-'.strtoupper(substr(preg_replace('/[^a-z]/i', '', $kind), 0, 4)).'-'.now()->format('Ym').'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }

    protected function displayValue(Model $record, string $name, array $field)
    {
        $value = $record->{$name};

        return match ($field['type'] ?? 'text') {
            'currency' => $value !== null ? number_format((float) $value, 0, ',', '.') : '-',
            'date' => $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '-',
            'checkbox' => $value ? 'Ya' : 'Tidak',
            'select' => $field['options'][$value] ?? $value,
            default => $value,
        };
    }

    public function moduleMeta(): array
    {
        return [
            'key' => $this->moduleKey,
            'label' => $this->module()['label'] ?? $this->moduleKey,
            'description' => $this->module()['description'] ?? '',
            'color' => $this->module()['color'] ?? '#334155',
            'pages' => collect($this->pages)->map(fn ($config, $page) => [
                'key' => $page,
                'title' => $config['title'] ?? \Illuminate\Support\Str::headline($page),
                'singular' => $config['singular'] ?? '',
                'readonly' => (bool) ($config['readonly'] ?? false),
            ])->values()->all(),
        ];
    }

    public function summaryForApi(): array
    {
        $pageCounts = [];

        foreach ($this->pages as $page => $config) {
            $class = $this->modelFor($page);
            $query = $class::query();

            if ($this->usesKindColumn($page)) {
                $query->where('kind', $config['kind'] ?? $page);
            }

            $pageCounts[$page] = $query->count();
        }

        $dashboardClass = $this->dashboardModel();

        $statusCounts = $dashboardClass::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return [
            'page_counts' => $pageCounts,
            'status_counts' => $statusCounts,
            'total' => array_sum($pageCounts),
        ];
    }

    public function listForApi(Request $request, string $page): array
    {
        $this->pageConfig($page);

        $titleColumn = $this->titleColumnFor($page);
        $query = $this->queryFor($page);

        if ($q = trim((string) $request->input('q', ''))) {
            $query->where(function ($w) use ($q, $titleColumn) {
                $w->where('code', 'like', '%'.$q.'%')->orWhere($titleColumn, 'like', '%'.$q.'%');
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $perPage = min(max($request->integer('per_page', 15), 5), 50);
        $paginator = $query->latest('id')->paginate($perPage);
        $fields = collect($this->fieldsFor($page))->filter(fn ($field) => $field['table'] ?? false);

        $items = collect($paginator->items())->map(function ($record) use ($fields, $titleColumn) {
            $columns = [];

            foreach ($fields as $name => $field) {
                $columns[] = [
                    'name' => $name,
                    'label' => $field['label'] ?? $name,
                    'value' => $name === 'status'
                        ? ($this->statuses[$record->status] ?? $record->status)
                        : $this->displayValue($record, $name, $field),
                ];
            }

            return [
                'id' => $record->id,
                'code' => $record->code,
                'title' => $record->{$titleColumn},
                'status' => $record->status,
                'status_label' => $this->statuses[$record->status] ?? $record->status,
                'created_at' => optional($record->created_at)->format('d/m/Y H:i'),
                'columns' => $columns,
            ];
        });

        return [
            'title' => $this->pageConfig($page)['title'],
            'title_column' => $titleColumn,
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function detailForApi(string $page, int $id): array
    {
        $record = $this->findRecord($page, $id);
        $fields = $this->fieldsFor($page);

        $items = [];

        foreach ($fields as $name => $field) {
            $items[] = [
                'name' => $name,
                'label' => $field['label'] ?? $name,
                'type' => $field['type'] ?? 'text',
                'value' => $name === 'status'
                    ? ($this->statuses[$record->status] ?? $record->status)
                    : $this->displayValue($record, $name, $field),
            ];
        }

        return [
            'id' => $record->id,
            'code' => $record->code,
            'title' => $record->{$this->titleColumnFor($page)},
            'status' => $record->status,
            'status_label' => $this->statuses[$record->status] ?? $record->status,
            'created_at' => optional($record->created_at)->format('d/m/Y H:i'),
            'updated_at' => optional($record->updated_at)->format('d/m/Y H:i'),
            'fields' => $items,
        ];
    }

}

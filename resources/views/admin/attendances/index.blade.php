<x-app-layout>
    <x-slot name="header">{{ __('ui.attendances') }}</x-slot>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.attendance_records') }}</h2>
        <a href="{{ route('admin.attendance-corrections.index') }}"
           class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100">
            {{ __('ui.add_manual_attendance') }}
        </a>
    </div>

    <div x-data="{ editOpen: false, editId: null, editName: '', editReasonId: '', editDate: '', editCheckIn: '', editCheckOut: '', editNotes: '', editStatus: 'valid', createOpen: false, createDate: '{{ now()->format('Y-m-d') }}', bulkOpen: false, bulkDate: '{{ now()->format('Y-m-d') }}', bulkMode: 'WFH' }">
    <div class="mb-3 flex flex-wrap justify-end gap-2">
        <button type="button" @click="createOpen = true"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ __('ui.add_attendance') }}
        </button>
        <button type="button" @click="bulkOpen = true; document.querySelectorAll('.bulk-employee-checkbox, .bulk-select-all-employee').forEach(function (cb) { cb.checked = false; })"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            Absen / Edit Massal
        </button>
        <label class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700">
            <input type="checkbox" id="attendance-select-all"
                   onclick="document.querySelectorAll('.attendance-bulk-checkbox').forEach(function (b) { b.checked = this.checked; }, this); var btn = document.getElementById('attendance-bulk-delete-btn'); if (btn) { btn.classList.toggle('hidden', !this.checked); btn.classList.toggle('inline-flex', this.checked); }"
                   class="h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
            {{ __('ui.select_all') }}
        </label>
        <form id="attendance-bulk-delete-form" method="POST" action="{{ route('admin.attendances.bulk-destroy') }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        <button type="submit" form="attendance-bulk-delete-form" id="attendance-bulk-delete-btn"
                onclick="return confirm('{{ __('ui.confirm_delete_selected') }}')"
                class="hidden items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
            {{ __('ui.delete_selected') }}
        </button>
    </div>
    <form method="GET" action="{{ route('admin.attendances.index') }}" data-auto-filter class="mb-4 space-y-2">
        <div class="flex flex-wrap items-end gap-2">
            <div class="flex flex-col gap-1">
                <label for="filter_type" class="text-xs font-semibold text-gray-500">{{ __('ui.filter_by') }}</label>
                <select id="filter_type" name="filter_type" aria-label="{{ __('ui.filter_by') }}"
                        onchange="this.form.requestSubmit()"
                        class="min-w-[11rem] rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                    <option value="date" @selected($filterType === 'date')>{{ __('ui.by_date') }}</option>
                    <option value="month" @selected($filterType === 'month')>{{ __('ui.by_month') }}</option>
                </select>
            </div>
            @if($filterType === 'date')
                <div class="flex flex-col gap-1" data-filter-panel="date">
                    <label for="filter_date" class="text-xs font-semibold text-gray-500">{{ __('ui.by_date') }}</label>
                    <input
                        id="filter_date"
                        type="date"
                        name="date"
                        value="{{ $date }}"
                        title="{{ __('ui.by_date') }}"
                        aria-label="{{ __('ui.by_date') }}"
                        onchange="this.form.requestSubmit()"
                        class="min-w-[11rem] rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            @else
                <div class="flex flex-col gap-1" data-filter-panel="month">
                    <label for="filter_month" class="text-xs font-semibold text-gray-500">{{ __('ui.by_month') }}</label>
                    <input
                        id="filter_month"
                        type="month"
                        name="month"
                        value="{{ $month }}"
                        title="{{ __('ui.by_month') }}"
                        aria-label="{{ __('ui.by_month') }}"
                        onchange="this.form.requestSubmit()"
                        class="min-w-[11rem] rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            @endif
            <div class="flex flex-col gap-1">
                <label for="filter_status" class="text-xs font-semibold text-gray-500">{{ __('ui.status') }}</label>
                <select id="filter_status" name="status" aria-label="{{ __('ui.status') }}" onchange="this.form.requestSubmit()"
                        class="rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                    <option value="">{{ __('ui.all_status') }}</option>
                    <option value="valid" @selected($status === 'valid')>{{ __('ui.statuses.valid') }}</option>
                    <option value="pending" @selected($status === 'pending')>{{ __('ui.statuses.pending') }}</option>
                    <option value="invalid" @selected($status === 'invalid')>{{ __('ui.statuses.invalid') }}</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="{{ __('ui.search_attendances') }}"
                class="flex-1 rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500"
            >
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                {{ __('ui.filter') }}
            </button>
            @if($search !== '' || $status || $date !== '' || $filterType === 'date' || $month !== now()->format('Y-m'))
                <a href="{{ route('admin.attendances.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition text-center">
                    {{ __('ui.reset') }}
                </a>
            @endif
            <label class="flex items-center gap-2 text-sm text-gray-600">
                {{ __('ui.per_page') }}
                <select name="per_page" onchange="this.form.requestSubmit()"
                        class="rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                    @foreach([5, 10, 15, 25, 50, 100] as $option)
                        <option value="{{ $option }}" @selected((int) $perPage === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </form>

    <x-table-view
        :headers="[
            '',
            __('ui.employee'),
            __('ui.date'),
            __('ui.reason'),
            __('ui.notes'),
            __('ui.check_in'),
            __('ui.check_out'),
            __('ui.status'),
            __('ui.actions'),
        ]"
        :empty="__('ui.no_attendance_records')"
    >
        @foreach($attendances as $attendance)
            <tr>
                <td data-label="" class="px-4 py-4">
                    <input type="checkbox" name="ids[]" value="{{ $attendance->id }}" form="attendance-bulk-delete-form"
                           aria-label="{{ __('ui.select_all') }}"
                           class="attendance-bulk-checkbox h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500"
                           onclick="var boxes=document.querySelectorAll('.attendance-bulk-checkbox'); var btn=document.getElementById('attendance-bulk-delete-btn'); if(btn){var any=Array.from(boxes).some(function(b){return b.checked;}); btn.classList.toggle('hidden', !any); btn.classList.toggle('inline-flex', any);}">
                </td>
                <td data-label="{{ __('ui.employee') }}" class="px-6 py-4 whitespace-nowrap">
                    <x-employee-cell :user="$attendance->user" />
                </td>
                <td data-label="{{ __('ui.date') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $attendance->date->format('d-m-Y') }}
                </td>
                <td data-label="{{ __('ui.date') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $attendance->date->format('d-m-Y') }}
                </td>
                <td data-label="{{ __('ui.reason') }}" class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                    {{ $attendance->attendanceReason?->name ?? '-' }}
                </td>
                <td data-label="{{ __('ui.notes') }}" class="px-6 py-4 text-sm text-gray-500">
                    @if($attendance->notes)
                        <span class="whitespace-pre-line">{{ $attendance->notes }}</span>
                    @else
                        -
                    @endif
                </td>
                <td data-label="{{ __('ui.check_in') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}
                </td>
                <td data-label="{{ __('ui.check_out') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                </td>
                <td data-label="{{ __('ui.status') }}" class="px-6 py-4 whitespace-nowrap">
                    @php($leaveOnDay = $leaveByUserDate[$attendance->user_id][$attendance->date->toDateString()] ?? null)
                    @if($leaveOnDay)
                        <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                            {{ __('ui.leave') }}@if($leaveOnDay->leaveType) — {{ $leaveOnDay->leaveType->name }}@endif
                        </span>
                    @elseif($attendance->status !== 'valid')
                        <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                            {{ $attendance->statusLabel() }}
                        </span>
                    @elseif($attendance->late_duration > 0)
                        <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                            {{ $attendance->lateDurationLabel() }}
                        </span>
                    @else
                        <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                            {{ __('ui.on_time') }}
                        </span>
                    @endif
                </td>
                <td data-label="{{ __('ui.actions') }}" class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="relative inline-block text-left" x-data="{ open: false, top: 0, left: 0 }">
                        <button
                            type="button"
                            class="inline-flex h-8 w-8 items-center justify-center rounded text-gray-500 hover:bg-gray-100 hover:text-gray-700"
                            aria-label="{{ __('ui.actions') }}"
                            :aria-expanded="open"
                            @click="
                                const rect = $el.getBoundingClientRect();
                                const menuHeight = 112;

                                open = ! open;
                                top = rect.bottom + menuHeight > window.innerHeight
                                    ? rect.top - menuHeight - 4
                                    : rect.bottom + 4;
                                left = Math.max(8, Math.min(rect.right - 192, window.innerWidth - 200));
                            "
                            @keydown.escape.window="open = false"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM10 11.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3ZM10 17a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
                            </svg>
                        </button>

                        <div
                            x-show="open"
                            x-transition
                            @click.outside="open = false"
                            :style="`top: ${top}px; left: ${left}px;`"
                            class="fixed z-50 w-48 rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5"
                            style="display: none;"
                        >
                            <a href="{{ route('admin.attendances.show', $attendance) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                {{ __('ui.view') }}
                            </a>
                            <button type="button"
                                    @click="
                                        editOpen = true;
                                        editId = {{ $attendance->id }};
                                        editName = @js($attendance->user?->name);
                                        editReasonId = @js((string) ($attendance->attendance_reason_id ?? ''));
                                        editDate = @js($attendance->date->format('Y-m-d'));
                                        editCheckIn = @js($attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '');
                                        editCheckOut = @js($attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '');
                                        editNotes = @js((string) ($attendance->notes ?? ''));
                                        editStatus = @js((string) ($attendance->status ?? 'valid'));
                                    "
                                    class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">
                                Edit Absen
                            </button>
                            <form method="POST" action="{{ route('admin.attendances.destroy', $attendance) }}"
                                  onsubmit="return confirm('{{ __('ui.confirm_delete_text') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                    {{ __('ui.delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-table-view>

    <div class="mt-6">
        {{ $attendances->links() }}
    </div>

    <div x-show="createOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl" @click.outside="createOpen = false">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ __('ui.add_attendance') }}</h3>
                    <p class="text-xs text-gray-500">{{ __('ui.add_attendance_help') }}</p>
                </div>
                <button type="button" @click="createOpen = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.attendances.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.employee') }} *</label>
                    <select name="user" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                        <option value="">{{ __('ui.select_employee') }}</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->name }}@if($employee->employee_id) — {{ $employee->employee_id }}@endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.date') }} *</label>
                    <input type="date" name="date" x-model="createDate" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_in_time') }}</label>
                        <input type="time" name="check_in_time" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_out_time') }}</label>
                        <input type="time" name="check_out_time" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.attendance_reason') }}</label>
                    <select name="attendance_reason_id" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                        <option value="">{{ __('ui.none') }}</option>
                        @foreach ($reasons as $reason)
                            <option value="{{ $reason->id }}">{{ $reason->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.notes') }}</label>
                    <textarea name="notes" rows="2" maxlength="500" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm"></textarea>
                </div>
                <p class="text-xs text-gray-500">{{ __('ui.at_least_one_time_required') }}</p>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ __('ui.save') }}
                </button>
            </form>
        </div>
    </div>

    <div x-show="bulkOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl" @click.outside="bulkOpen = false">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Absen / Edit Massal</h3>
                    <p class="text-xs text-gray-500">Buat atau ubah absensi seluruh karyawan pada tanggal tertentu.</p>
                </div>
                <button type="button" @click="bulkOpen = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.attendances.bulk') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="date" x-model="bulkDate" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">Mode Kehadiran</label>
                    <select name="work_mode" x-model="bulkMode" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                        <option value="WFO">WFO — Work From Office</option>
                        <option value="WFH">WFH — Work From Home</option>
                        <option value="WFA">WFA — Work From Anywhere</option>
                    </select>
                </div>
                <div>
                    <div class="mb-1 flex items-center justify-between gap-2">
                        <label class="block text-sm font-medium text-gray-700">{{ __('ui.select_employees') }}</label>
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600">
                            <input type="checkbox"
                                   onclick="document.querySelectorAll('.bulk-employee-checkbox').forEach(function (cb) { cb.checked = this.checked; }, this)"
                                   class="bulk-select-all-employee h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                            {{ __('ui.select_all') }}
                        </label>
                    </div>
                    <div class="max-h-48 space-y-1 overflow-y-auto rounded-xl border border-gray-200 p-2">
                        @forelse($employees as $employee)
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-gray-700 hover:bg-gray-50">
                                <input type="checkbox" name="user_ids[]" value="{{ $employee->id }}"
                                       class="bulk-employee-checkbox h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                <span>{{ $employee->name }}@if($employee->employee_id) — {{ $employee->employee_id }}@endif</span>
                            </label>
                        @empty
                            <p class="px-2 py-1 text-xs text-gray-500">{{ __('ui.no_team_members') }}</p>
                        @endforelse
                    </div>
                </div>
                <p class="text-xs text-gray-500">
                    Karyawan yang belum punya absensi pada tanggal tersebut akan dibuatkan absensi masuk dan status valid.
                    Data yang sudah ada akan diubah mode kehadirannya. Karyawan yang sedang cuti approved akan dilewati.
                </p>
                <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    Simpan Absen Massal
                </button>
            </form>
        </div>
    </div>

    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl" @click.outside="editOpen = false">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Edit Absen</h3>
                    <p class="text-xs text-gray-500" x-text="editName"></p>
                </div>
                <button type="button" @click="editOpen = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form method="POST" :action="'{{ url('/hrm/admin/attendances') }}/' + editId" class="mt-4 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.date') }} *</label>
                    <input type="date" name="date" x-model="editDate" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_in_time') }}</label>
                        <input type="time" name="check_in_time" x-model="editCheckIn" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_out_time') }}</label>
                        <input type="time" name="check_out_time" x-model="editCheckOut" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.attendance_reason') }}</label>
                    <select name="attendance_reason_id" x-model="editReasonId" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                        <option value="">{{ __('ui.none') }}</option>
                        @foreach ($reasons as $reason)
                            <option value="{{ $reason->id }}">{{ $reason->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.status') }}</label>
                    <select name="status" x-model="editStatus" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                        <option value="valid">{{ __('ui.statuses.valid') }}</option>
                        <option value="pending">{{ __('ui.statuses.pending') }}</option>
                        <option value="invalid">{{ __('ui.statuses.invalid') }}</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.notes') }}</label>
                    <textarea name="notes" x-model="editNotes" rows="2" maxlength="500" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm"></textarea>
                </div>
                <p class="text-xs text-gray-500">{{ __('ui.at_least_one_time_required') }}</p>
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ __('ui.save') }}
                </button>
            </form>
        </div>
    </div>
    </div>
</x-app-layout>

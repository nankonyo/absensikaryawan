<x-app-layout>
    <x-slot name="header">{{ __('ui.add_manual_attendance') }}</x-slot>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.add_manual_attendance') }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ __('ui.add_manual_attendance_help') }}</p>
        </div>
        <a href="{{ route('admin.attendances.index') }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition">
            {{ __('ui.all_attendance_records') }}
        </a>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h3 class="text-lg font-bold text-gray-900">{{ __('ui.manual_attendance_all_employees') }}</h3>
            <p class="mt-1 text-sm text-gray-500">{{ __('ui.manual_attendance_range_help') }}</p>
        </div>
        <form method="POST" action="{{ route('admin.attendance-corrections.manual') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.employee') }}</label>
                <select name="user" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    <option value="">{{ __('ui.all_employees') }}</option>
                    @foreach(($employees ?? collect()) as $employee)
                        <option value="{{ $employee->id }}" @selected((string) old('user') === (string) $employee->id)>
                            {{ $employee->name }}@if($employee->employee_id) — {{ $employee->employee_id }}@endif
                        </option>
                    @endforeach
                </select>
                @error('user')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">{{ __('ui.manual_attendance_employee_help') }}</p>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.start_date') }} *</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    @error('start_date')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.end_date') }} *</label>
                    <input type="date" name="end_date" value="{{ old('end_date', now()->format('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    @error('end_date')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_in_time') }}</label>
                    <input type="time" name="check_in_time" value="{{ old('check_in_time', '08:00') }}"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    @error('check_in_time')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_out_time') }}</label>
                    <input type="time" name="check_out_time" value="{{ old('check_out_time', '17:00') }}"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                    @error('check_out_time')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.work_mode') }} *</label>
                    <select name="work_mode" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                        <option value="WFO" @selected(old('work_mode', 'WFO') === 'WFO')>{{ __('ui.work_mode_wfo') }}</option>
                        <option value="WFH" @selected(old('work_mode') === 'WFH')>{{ __('ui.work_mode_wfh') }}</option>
                        <option value="WFA" @selected(old('work_mode') === 'WFA')>{{ __('ui.work_mode_wfa') }}</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.notes') }}</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" maxlength="500"
                           class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                </div>
            </div>
            <p class="text-xs text-gray-500">{{ __('ui.manual_attendance_no_face_help') }}</p>
            <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                {{ __('ui.save_manual_attendance') }}
            </button>
        </form>
    </div>

    <div class="mb-3">
        <h3 class="text-lg font-bold text-gray-900">{{ __('ui.employee_forgot_attendance_reports') }}</h3>
        <p class="mt-1 text-xs text-gray-500">{{ __('ui.forgot_attendance_admin_help') }}</p>
    </div>

    <form method="GET" action="{{ route('admin.attendance-corrections.index') }}" class="mb-4 flex flex-col sm:flex-row gap-2">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="{{ __('ui.search_attendances') }}"
            class="flex-1 rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500"
        >
        <select name="status" onchange="this.form.requestSubmit()"
                class="rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
            <option value="">{{ __('ui.all_status') }}</option>
            <option value="pending" @selected($status === 'pending')>{{ __('ui.statuses.pending') }}</option>
            <option value="approved" @selected($status === 'approved')>{{ __('ui.statuses.approved') }}</option>
            <option value="rejected" @selected($status === 'rejected')>{{ __('ui.statuses.rejected') }}</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
            {{ __('ui.filter') }}
        </button>
        @if($search !== '' || $status)
            <a href="{{ route('admin.attendance-corrections.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition text-center">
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
    </form>

    <div x-data="{ open: false, id: null, name: '', employeeId: '', date: '', checkIn: '', checkOut: '', reason: '', status: '', reviewNotes: '' }">
        <x-table-view
            :headers="[
                __('ui.employee'),
                __('ui.date'),
                __('ui.check_in'),
                __('ui.check_out'),
                __('ui.reason'),
                __('ui.status'),
                __('ui.actions'),
            ]"
            :empty="__('ui.no_attendance_corrections')"
        >
            @foreach($corrections as $correction)
                <tr>
                    <td data-label="{{ __('ui.employee') }}" class="px-6 py-4 whitespace-nowrap">
                        <x-employee-cell :user="$correction->user" />
                    </td>
                    <td data-label="{{ __('ui.date') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $correction->date->format('d/m/Y') }}
                    </td>
                    <td data-label="{{ __('ui.check_in') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $correction->check_in_time ? \Carbon\Carbon::parse($correction->check_in_time)->format('H:i') : '-' }}
                    </td>
                    <td data-label="{{ __('ui.check_out') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $correction->check_out_time ? \Carbon\Carbon::parse($correction->check_out_time)->format('H:i') : '-' }}
                    </td>
                    <td data-label="{{ __('ui.reason') }}" class="px-6 py-4 text-sm text-gray-500">
                        <span class="whitespace-pre-line">{{ $correction->reason }}</span>
                    </td>
                    <td data-label="{{ __('ui.status') }}" class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                            {{ $correction->statusLabel() }}
                        </span>
                    </td>
                    <td data-label="{{ __('ui.actions') }}" class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <x-action-menu :height="72">
                            <button type="button"
                                    @click="
                                        open = true;
                                        id = {{ $correction->id }};
                                        name = @js($correction->user?->name);
                                        employeeId = @js($correction->user?->employee_id);
                                        date = @js($correction->date->format('Y-m-d'));
                                        checkIn = @js($correction->check_in_time ? \Carbon\Carbon::parse($correction->check_in_time)->format('H:i') : '');
                                        checkOut = @js($correction->check_out_time ? \Carbon\Carbon::parse($correction->check_out_time)->format('H:i') : '');
                                        reason = @js($correction->reason);
                                        status = @js($correction->status);
                                        reviewNotes = @js((string) ($correction->review_notes ?? ''));
                                    "
                                    class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100">
                                {{ $correction->isPending() ? __('ui.process') : __('ui.view') }}
                            </button>
                        </x-action-menu>
                    </td>
                </tr>
            @endforeach
        </x-table-view>

        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-5 shadow-xl" @click.outside="open = false">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ __('ui.process_attendance_correction') }}</h3>
                        <p class="text-xs text-gray-500">
                            <span x-text="name"></span>
                            <span x-show="employeeId"> &middot; <span x-text="employeeId"></span></span>
                        </p>
                    </div>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="mt-4 rounded-lg bg-gray-50 p-3 text-sm text-gray-700">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">{{ __('ui.reason') }}</p>
                    <p class="mt-1 whitespace-pre-line" x-text="reason"></p>
                </div>

                <template x-if="status === 'pending'">
                    <div class="mt-4 space-y-5">
                        <form method="POST" :action="'{{ url('/hrm/admin/attendance-corrections') }}/' + id + '/approve'" class="space-y-3">
                            @csrf
                            <p class="text-sm font-semibold text-gray-800">{{ __('ui.edit_and_approve_attendance') }}</p>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.date') }} *</label>
                                <input type="date" name="date" x-model="date" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_in_time') }}</label>
                                    <input type="time" name="check_in_time" x-model="checkIn" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.check_out_time') }}</label>
                                    <input type="time" name="check_out_time" x-model="checkOut" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.attendance_reason') }}</label>
                                <select name="attendance_reason_id" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm">
                                    <option value="">{{ __('ui.none') }}</option>
                                    @foreach($reasons as $reason)
                                        <option value="{{ $reason->id }}">{{ $reason->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.notes') }}</label>
                                <textarea name="review_notes" rows="2" maxlength="500" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm"></textarea>
                            </div>
                            <button type="submit" class="w-full rounded-xl bg-emerald-600 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                                {{ __('ui.save_and_approve') }}
                            </button>
                        </form>

                        <form method="POST" :action="'{{ url('/hrm/admin/attendance-corrections') }}/' + id + '/reject'" class="space-y-3 border-t border-gray-100 pt-4">
                            @csrf
                            <p class="text-sm font-semibold text-gray-800">{{ __('ui.reject_report') }}</p>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">{{ __('ui.reject_reason') }} *</label>
                                <textarea name="review_notes" rows="2" required maxlength="500" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm"></textarea>
                            </div>
                            <button type="submit" class="w-full rounded-xl bg-red-600 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                                {{ __('ui.reject') }}
                            </button>
                        </form>
                    </div>
                </template>

                <template x-if="status !== 'pending'">
                    <div class="mt-4">
                        <p class="text-sm text-gray-500">{{ __('ui.hrd_notes') }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-gray-800" x-text="reviewNotes || '-'"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="mt-6">
        {{ $corrections->links() }}
    </div>
</x-app-layout>

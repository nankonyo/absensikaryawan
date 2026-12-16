<x-app-layout>
    <x-slot name="header">{{ __('ui.attendance_history') }}</x-slot>
    <div>
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.attendance_records') }}</h2>
        </div>

        <form method="GET" action="{{ route('karyawan.attendance.history') }}" class="mb-4 flex flex-col sm:flex-row gap-2">
            <input
                type="month"
                name="month"
                value="{{ $month }}"
                class="rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500"
            >
            <select name="status" onchange="this.form.requestSubmit()"
                    class="rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500">
                <option value="">{{ __('ui.all_status') }}</option>
                <option value="valid" @selected($status === 'valid')>{{ __('ui.statuses.valid') }}</option>
                <option value="pending" @selected($status === 'pending')>{{ __('ui.statuses.pending') }}</option>
                <option value="invalid" @selected($status === 'invalid')>{{ __('ui.statuses.invalid') }}</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                {{ __('ui.filter') }}
            </button>
            @if($month !== now()->format('Y-m') || $status)
                <a href="{{ route('karyawan.attendance.history') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition text-center">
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

        <x-table-view
            :headers="[
                __('ui.date'),
                __('ui.check_in'),
                __('ui.check_out'),
                __('ui.status'),
                __('ui.actions'),
            ]"
            :empty="__('ui.no_attendance_records_month')"
        >
            @foreach($attendances as $attendance)
                <tr>
                    <td data-label="{{ __('ui.date') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $attendance->date->format('d/m/Y') }}
                    </td>
                    <td data-label="{{ __('ui.check_in') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}
                    </td>
                    <td data-label="{{ __('ui.check_out') }}" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                    </td>
                    <td data-label="{{ __('ui.status') }}" class="px-6 py-4 whitespace-nowrap">
                        @if($attendance->status !== 'valid')
                            <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                                {{ $attendance->statusLabel() }}
                            </span>
                            @if($attendance->attendanceReason)
                                <span class="ml-2 text-xs text-gray-500">{{ $attendance->attendanceReason->name }}</span>
                            @endif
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
                        <a href="{{ route('karyawan.attendance.show', $attendance) }}"
                           class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">
                            {{ __('ui.view') }}
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-table-view>

        <div class="mt-6">
            {{ $attendances->links() }}
        </div>
    </div>
</x-app-layout>

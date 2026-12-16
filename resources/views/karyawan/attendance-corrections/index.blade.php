<x-app-layout>
    <x-slot name="header">{{ __('ui.attendance_corrections') }}</x-slot>
    <div>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('ui.forgot_attendance_reports') }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ __('ui.forgot_attendance_reports_help') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('karyawan.attendance.index') }}"
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition">
                    {{ __('ui.back_to_attendance') }}
                </a>
                <a href="{{ route('karyawan.attendance.corrections.create') }}"
                   class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    {{ __('ui.report_forgot_attendance') }}
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('karyawan.attendance.corrections.index') }}" class="mb-4 flex flex-col sm:flex-row gap-2">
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
                __('ui.reason'),
                __('ui.status'),
                __('ui.actions'),
            ]"
            :empty="__('ui.no_attendance_corrections')"
        >
            @foreach($corrections as $correction)
                <tr>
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
                        @if($correction->review_notes)
                            <p class="mt-1 text-xs text-gray-400">{{ __('ui.hrd_notes') }}: {{ $correction->review_notes }}</p>
                        @endif
                    </td>
                    <td data-label="{{ __('ui.status') }}" class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center rounded border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700">
                            {{ $correction->statusLabel() }}
                        </span>
                    </td>
                    <td data-label="{{ __('ui.actions') }}" class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @if($correction->isPending())
                            <form method="POST" action="{{ route('karyawan.attendance.corrections.destroy', $correction) }}"
                                  onsubmit="return confirm('{{ __('ui.confirm_title') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('ui.delete') }}</button>
                            </form>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-table-view>

        <div class="mt-6">
            {{ $corrections->links() }}
        </div>
    </div>
</x-app-layout>

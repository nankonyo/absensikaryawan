<x-app-layout>
    <x-slot name="header">{{ __('ui.report_forgot_attendance') }}</x-slot>
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('karyawan.attendance.corrections.index') }}" class="text-blue-600 hover:underline">
                {{ __('ui.back_to_forgot_attendance_reports') }}
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('ui.report_forgot_attendance') }}</h2>
            <p class="mb-6 text-sm text-gray-500">{{ __('ui.forgot_attendance_form_help') }}</p>

            <div class="mb-6 rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                <p><span class="font-semibold">{{ __('ui.employee') }}:</span> {{ auth()->user()->name }}</p>
                <p><span class="font-semibold">{{ __('ui.username') }}:</span> {{ auth()->user()->email }}</p>
                @if(auth()->user()->employee_id)
                    <p><span class="font-semibold">{{ __('ui.employee_id') }}:</span> {{ auth()->user()->employee_id }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('karyawan.attendance.corrections.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.date') }} *</label>
                    <input type="date" name="date" value="{{ old('date') }}" max="{{ now()->format('Y-m-d') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.check_in_time') }}</label>
                        <input type="time" name="check_in_time" value="{{ old('check_in_time') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('check_in_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.check_out_time') }}</label>
                        <input type="time" name="check_out_time" value="{{ old('check_out_time') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('check_out_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <p class="text-xs text-gray-500">{{ __('ui.forgot_attendance_time_help') }}</p>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.reason') }} *</label>
                    <textarea name="reason" rows="4" required maxlength="500"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="{{ __('ui.forgot_attendance_reason_placeholder') }}">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">{{ __('ui.max_500_chars') }}</p>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('karyawan.attendance.corrections.index') }}"
                       class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                        {{ __('ui.cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        {{ __('ui.submit_request') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

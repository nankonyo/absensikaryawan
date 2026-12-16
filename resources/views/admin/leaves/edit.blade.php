<x-app-layout>
    <x-slot name="header">{{ __('ui.edit_leave_period') }}</x-slot>
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.leaves.show', $leave) }}" class="text-blue-600 hover:underline">
                {{ __('ui.back_to_leave') }}
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('ui.edit_leave_period') }}</h2>
            <p class="text-sm text-gray-500 mb-6">{{ $leave->user?->name }}@if($leave->user?->employee_id) &middot; {{ $leave->user->employee_id }}@endif</p>

            <form method="POST" action="{{ route('admin.leaves.update', $leave) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.start_date') }} *</label>
                        <input type="date" id="start_date" name="start_date"
                               value="{{ old('start_date', $leave->start_date->format('Y-m-d')) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('start_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.end_date') }} *</label>
                        <input type="date" id="end_date" name="end_date"
                               value="{{ old('end_date', $leave->end_date->format('Y-m-d')) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('end_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('ui.days_label') }} *</label>
                    <input type="number" id="days" name="days" min="1" max="366"
                           value="{{ old('days', $leave->days) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('days')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">{{ __('ui.edit_leave_period_help') }}</p>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.leaves.show', $leave) }}"
                       class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                        {{ __('ui.cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        {{ __('ui.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const start = document.getElementById('start_date');
            const end = document.getElementById('end_date');
            const days = document.getElementById('days');

            function syncDays() {
                if (!start.value || !end.value) {
                    return;
                }

                const startDate = new Date(start.value + 'T00:00:00');
                const endDate = new Date(end.value + 'T00:00:00');

                if (endDate < startDate) {
                    return;
                }

                days.value = Math.round((endDate - startDate) / 86400000) + 1;
            }

            start.addEventListener('change', syncDays);
            end.addEventListener('change', syncDays);
        })();
    </script>
</x-app-layout>

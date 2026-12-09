@props([
    'action',
    'button' => __('ui.verify_selected'),
])

<form id="bulk-form" method="POST" action="{{ $action }}" class="hidden">
    @csrf
</form>

<div id="bulk-bar" class="mb-4 hidden items-center justify-between gap-3 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
    <label class="flex items-center gap-2 text-sm font-medium text-blue-800">
        <input type="checkbox" id="bulk-select-all" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
        {{ __('ui.select_all') }}
        (<span id="bulk-count">0</span> {{ __('ui.selected') }})
    </label>
    <button type="submit" form="bulk-form" id="bulk-submit"
            class="hidden rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
        {{ $button }}
    </button>
</div>

<script>
    (function () {
        const bar = document.getElementById('bulk-bar');
        const counter = document.getElementById('bulk-count');
        const selectAll = document.getElementById('bulk-select-all');
        const submit = document.getElementById('bulk-submit');

        if (!bar || !counter) {
            return;
        }

        const boxes = () => Array.from(document.querySelectorAll('.bulk-checkbox'));

        function refresh() {
            const all = boxes();
            const checked = all.filter((box) => box.checked);

            counter.textContent = checked.length;
            bar.classList.toggle('hidden', all.length === 0);
            bar.classList.toggle('flex', all.length > 0);

            if (submit) {
                submit.classList.toggle('hidden', checked.length === 0);
            }

            if (selectAll) {
                selectAll.checked = all.length > 0 && checked.length === all.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
            }
        }

        document.addEventListener('change', function (event) {
            if (event.target === selectAll) {
                boxes().forEach((box) => { box.checked = selectAll.checked; });
            }

            if (event.target === selectAll || event.target.classList.contains('bulk-checkbox')) {
                refresh();
            }
        });

        refresh();
    })();
</script>

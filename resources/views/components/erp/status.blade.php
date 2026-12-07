@props(['status', 'label' => null])

@php
    $classes = [
        'draft' => 'bg-slate-100 text-slate-600',
        'submitted' => 'bg-blue-100 text-blue-700',
        'approved' => 'bg-emerald-100 text-emerald-700',
        'in_progress' => 'bg-indigo-100 text-indigo-700',
        'waiting' => 'bg-amber-100 text-amber-700',
        'waiting_approval' => 'bg-amber-100 text-amber-700',
        'waiting_customer' => 'bg-amber-100 text-amber-700',
        'completed' => 'bg-emerald-100 text-emerald-700',
        'resolved' => 'bg-emerald-100 text-emerald-700',
        'closed' => 'bg-slate-200 text-slate-700',
        'cancelled' => 'bg-rose-100 text-rose-700',
        'rejected' => 'bg-rose-100 text-rose-700',
        'overdue' => 'bg-rose-100 text-rose-700',
        'partial' => 'bg-orange-100 text-orange-700',
        'paid' => 'bg-emerald-100 text-emerald-700',
        'sent' => 'bg-blue-100 text-blue-700',
        'pending' => 'bg-amber-100 text-amber-700',
        'new' => 'bg-blue-100 text-blue-700',
        'open' => 'bg-blue-100 text-blue-700',
        'escalated' => 'bg-rose-100 text-rose-700',
        'returned' => 'bg-orange-100 text-orange-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $classes[$status] ?? 'bg-slate-100 text-slate-600' }}">
    {{ $label ?? $status }}
</span>

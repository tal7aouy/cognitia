@props(['status'])

@php
    $classes = match ($status->value) {
        'completed' => 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/30',
        'processing', 'pending' => 'bg-amber-500/15 text-amber-200 ring-amber-500/30',
        'failed' => 'bg-rose-500/15 text-rose-300 ring-rose-500/30',
        default => 'bg-slate-500/15 text-slate-300 ring-slate-500/30',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 {$classes}"]) }}>
    {{ $status->label() }}
</span>

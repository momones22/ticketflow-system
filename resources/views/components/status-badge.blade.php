@props(['status'])

@php
    $styles = match ($status) {
        'open' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'in_progress' => 'bg-sky-100 text-sky-800 ring-sky-200',
        'closed' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$styles}"]) }}>
    {{ str($status)->replace('_', ' ')->headline() }}
</span>

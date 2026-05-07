@props(['priority'])

@php
    $styles = match ($priority) {
        'high' => 'bg-rose-100 text-rose-800 ring-rose-200',
        'medium' => 'bg-orange-100 text-orange-800 ring-orange-200',
        'low' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$styles}"]) }}>
    {{ str($priority)->headline() }}
</span>

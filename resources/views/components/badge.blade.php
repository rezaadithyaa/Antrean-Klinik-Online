@props([
    'variant' => 'neutral',
])

@php
    $variants = [
        'primary' => 'bg-primary-50 text-primary-800 border-primary-200',
        'success' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
        'warning' => 'bg-amber-50 text-amber-900 border-amber-300',
        'danger' => 'bg-rose-50 text-rose-800 border-rose-300',
        'info' => 'bg-sky-50 text-sky-900 border-sky-300',
        'neutral' => 'bg-stone-soft text-slate-800 border-[#D4CEC2]',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold border ' . ($variants[$variant] ?? $variants['neutral'])]) }}>
    {{ $slot }}
</span>

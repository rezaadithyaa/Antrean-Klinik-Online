@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-primary-700 text-white hover:bg-primary-800 active:bg-primary-900 border border-transparent',
        'accent' => 'bg-accent-600 text-white hover:bg-accent-700 active:bg-accent-700 border border-transparent',
        'secondary' => 'bg-ink text-white hover:bg-slate-800 active:bg-slate-900 border border-transparent',
        'outline' => 'border border-[#C8C1B4] bg-white text-ink hover:bg-stone-soft active:bg-[#E7E2D8]',
        'danger' => 'bg-rose-700 text-white hover:bg-rose-800 active:bg-rose-900 border border-transparent',
        'ghost' => 'text-slate-700 hover:text-ink hover:bg-stone-soft border border-transparent',
    ];

    $sizes = [
        'sm' => 'px-3.5 min-h-[40px] text-xs rounded-md gap-1.5',
        'md' => 'px-4 min-h-[44px] text-sm rounded-md gap-2',
        'lg' => 'px-6 min-h-[48px] text-base rounded-md gap-2',
    ];

    $classes = 'inline-flex items-center justify-center font-semibold transition-colors duration-150 disabled:opacity-50 ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

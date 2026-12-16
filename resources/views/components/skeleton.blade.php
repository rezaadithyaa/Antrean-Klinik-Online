@props(['lines' => 3, 'label' => 'Memuat data...'])

<div {{ $attributes->merge(['class' => 'space-y-3']) }} role="status" aria-label="{{ $label }}">
    <span class="sr-only">{{ $label }}</span>
    <div class="skeleton h-5 w-2/5 rounded"></div>
    @for($i = 0; $i < $lines; $i++)
        <div class="skeleton h-3.5 {{ $i === $lines - 1 ? 'w-3/4' : 'w-full' }} rounded"></div>
    @endfor
</div>

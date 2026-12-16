@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-[#DDD8CE] ' . $padding]) }}>
    {{ $slot }}
</div>

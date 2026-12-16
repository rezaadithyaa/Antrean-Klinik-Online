@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'required' => false,
    'helper' => null,
])

<div class="space-y-1.5">
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-semibold text-ink">
            {{ $label }}
            @if($required)
                <span class="text-rose-700" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if($type === 'textarea')
        <textarea @if($name) id="{{ $name }}" name="{{ $name }}" @endif @if($required) required @endif
            {{ $attributes->merge(['class' => 'w-full rounded-md border border-[#C8C1B4] bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-slate-500 focus:border-primary-700 transition-colors']) }}>{{ $slot }}</textarea>
    @elseif($type === 'select')
        <select @if($name) id="{{ $name }}" name="{{ $name }}" @endif @if($required) required @endif
            {{ $attributes->merge(['class' => 'w-full min-h-[44px] rounded-md border border-[#C8C1B4] bg-white px-3.5 py-2 text-sm text-ink focus:border-primary-700 transition-colors']) }}>
            {{ $slot }}
        </select>
    @else
        <input type="{{ $type }}" @if($name) id="{{ $name }}" name="{{ $name }}" @endif @if($required) required @endif
            {{ $attributes->merge(['class' => 'w-full min-h-[44px] rounded-md border border-[#C8C1B4] bg-white px-3.5 py-2 text-sm text-ink placeholder:text-slate-500 focus:border-primary-700 transition-colors']) }} />
    @endif

    @if($helper)
        <p class="text-xs text-slate-600">{{ $helper }}</p>
    @endif
</div>

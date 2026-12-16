@props([
    'id',
    'title' => '',
    'maxWidth' => 'max-w-lg',
])

<div id="{{ $id }}" data-modal role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title"
     class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white rounded-lg shadow-xl border border-[#DDD8CE] w-full {{ $maxWidth }} overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#EAE5DC]">
            <h3 id="{{ $id }}-title" class="font-display font-bold text-lg text-ink">{{ $title }}</h3>
            <button type="button" data-modal-close aria-label="Tutup dialog"
                    class="min-w-[44px] min-h-[44px] -mr-2 inline-flex items-center justify-center rounded-md text-slate-600 hover:text-ink hover:bg-stone-soft transition-colors">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-6 max-h-[75vh] overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>

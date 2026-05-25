@props(['images' => [], 'startIndex' => 0])

<div x-data="{
    open: false,
    index: {{ $startIndex }},
    images: {{ json_encode($images, JSON_HEX_APOS | JSON_HEX_QUOT) }},
    get current() { return this.images[this.index] },
    prev() { this.index = this.index > 0 ? this.index - 1 : this.images.length - 1 },
    next() { this.index = this.index < this.images.length - 1 ? this.index + 1 : 0 },
    init() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') this.open = false
            if (e.key === 'ArrowLeft') this.prev()
            if (e.key === 'ArrowRight') this.next()
        })
    },
    openAt(i) { this.index = i; this.open = true }
}" x-cloak>
    {{ $slot }}
    <template x-if="open && images.length">
        <div class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center" @click.self="open = false">
            <button @click="open = false" class="absolute top-4 right-4 p-2 text-white/80 hover:text-white">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <button @click="prev" class="absolute left-4 p-2 text-white/80 hover:text-white">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </button>
            <img :src="current" class="max-h-[90vh] max-w-[90vw] object-contain rounded-lg">
            <button @click="next" class="absolute right-4 p-2 text-white/80 hover:text-white">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </button>
            <div class="absolute bottom-4 text-white/60 text-sm">
                <span x-text="`${index + 1} / ${images.length}`"></span>
            </div>
        </div>
    </template>
</div>

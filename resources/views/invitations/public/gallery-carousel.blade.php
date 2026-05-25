<section id="gallery" class="py-16 px-4 md:px-6 bg-white" x-data="{
    currentSlide: 0,
    images: {{ json_encode($invitation->galleries->sortBy('sort_order')->map(fn($g) => $g->type === 'image' ? $g->getUrl() : null)->filter()->values(), JSON_HEX_APOS | JSON_HEX_QUOT) }},
    prev() { this.currentSlide = this.currentSlide > 0 ? this.currentSlide - 1 : this.images.length - 1 },
    next() { this.currentSlide = this.currentSlide < this.images.length - 1 ? this.currentSlide + 1 : 0 }
}">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Gallery</h2>
            <p class="text-sm text-gray-500">Our Precious Moments</p>
        </div>
        <template x-if="images.length">
            <div class="relative">
                <div class="overflow-hidden rounded-2xl">
                    <template x-for="(img, i) in images" :key="i">
                        <img :src="img"
                             x-show="i === currentSlide"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="w-full aspect-[4/3] object-cover rounded-2xl">
                    </template>
                </div>
                <button @click="prev" class="absolute left-3 top-1/2 -translate-y-1/2 p-2 bg-white/80 rounded-full hover:bg-white transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </button>
                <button @click="next" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 bg-white/80 rounded-full hover:bg-white transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </button>
                <div class="flex justify-center gap-2 mt-4">
                    <template x-for="(img, i) in images" :key="i">
                        <button @click="currentSlide = i"
                                :class="currentSlide === i ? '' : 'opacity-30'"
                                class="w-2 h-2 rounded-full transition-all duration-300"
                                style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
                        </button>
                    </template>
                </div>
            </div>
        </template>
        <template x-if="!images.length">
            <p class="text-center text-gray-400 py-12">No photos yet</p>
        </template>
    </div>
</section>

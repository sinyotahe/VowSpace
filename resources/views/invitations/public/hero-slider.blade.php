<div class="relative h-screen w-full overflow-hidden"
    x-data="{
        images: [
            @if($invitation->getFirstMediaUrl('cover'))
                '{{ str_replace("'", "\u0027", $invitation->getCoverThumbUrl() ?: $invitation->getCoverUrl()) }}',
            @endif
            @if($invitation->getFirstMediaUrl('groom_photo'))
                '{{ str_replace("'", "\u0027", $invitation->getFirstMediaUrl('groom_photo')) }}',
            @endif
            @if($invitation->getFirstMediaUrl('bride_photo'))
                '{{ str_replace("'", "\u0027", $invitation->getFirstMediaUrl('bride_photo')) }}',
            @endif
        ],
        current: 0,
        interval: null,
        init() {
            if (this.images.length < 2) return
            this.interval = setInterval(() => {
                this.current = (this.current + 1) % this.images.length
            }, 5000)
        },
        destroy() {
            if (this.interval) clearInterval(this.interval)
        }
    }">
    @if($invitation->getFirstMediaUrl('cover'))
        <template x-for="(img, idx) in images" :key="idx">
            <img :src="img" alt="Slide"
                 class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000"
                 :class="idx === current ? 'opacity-100' : 'opacity-0'">
        </template>
    @else
        <div class="absolute inset-0" style="background: linear-gradient(135deg, hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 10%)), hsl(calc(var(--theme-h) + 60), calc(var(--theme-s) - 20%), calc(var(--theme-l) - 10%)))"></div>
    @endif
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- Slide indicators -->
    <div class="absolute bottom-32 left-1/2 -translate-x-1/2 z-20 flex gap-2" x-show="images.length > 1">
        <template x-for="(_, idx) in images" :key="idx">
            <button @click="current = idx"
                    class="w-2 h-2 rounded-full transition-all duration-300"
                    :class="idx === current ? 'w-6 bg-white' : 'bg-white/40'"></button>
        </template>
    </div>

    <div class="relative z-10 h-full flex flex-col items-center justify-center text-white px-6 text-center">
        <p class="text-sm md:text-base tracking-widest uppercase mb-4 opacity-80">The Wedding of</p>
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-display mb-2 break-words">{{ $invitation->groom_name ?? 'Budi' }}</h1>
        <p class="text-lg md:text-2xl font-display mb-1">&amp;</p>
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-display mb-6 break-words">{{ $invitation->bride_name ?? 'Anna' }}</h1>
        @if($invitation->wedding_date)
            <p class="text-sm md:text-base opacity-80">{{ $invitation->wedding_date->isoFormat('dddd, D MMMM YYYY') }}</p>
        @endif
        @if($invitation->quote_text)
            <p class="text-sm md:text-base italic opacity-70 mt-4 max-w-md leading-relaxed">"{{ $invitation->quote_text }}"</p>
        @endif
        <div class="mt-8 animate-bounce">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </div>
</div>

<div class="relative min-h-screen w-full overflow-hidden flex items-center justify-center">
    @php
        $coverUrl = $invitation->getCoverUrl();
        $coverThumb = $invitation->getCoverThumbUrl();
    @endphp
    <div class="absolute inset-0">
        @if($coverUrl)
            <img src="{{ $coverThumb ?: $coverUrl }}" alt="Cover" class="w-full h-full object-cover" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>
        @else
            <div class="absolute inset-0" style="background: linear-gradient(135deg, hsl(calc(var(--theme-h) + 20), var(--theme-s), calc(var(--theme-l) + 15%)), hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) - 10%)))"></div>
        @endif
    </div>
    <div class="relative z-10 text-center text-white px-6 max-w-2xl">
        <div class="mb-6">
            <span class="inline-block px-4 py-1 text-xs tracking-[0.25em] uppercase border border-white/20 rounded-full bg-white/10 backdrop-blur-sm">The Wedding of</span>
        </div>
        <h1 class="text-4xl sm:text-5xl md:text-7xl font-bold leading-tight mb-4 break-words">{{ $invitation->groom_name ?? 'Budi' }}</h1>
        <div class="flex items-center justify-center gap-3 md:gap-4 mb-4">
            <span class="w-10 md:w-16 h-px bg-white/30"></span>
            <span class="text-2xl md:text-4xl font-display text-rose-200">&amp;</span>
            <span class="w-10 md:w-16 h-px bg-white/30"></span>
        </div>
        <h1 class="text-4xl sm:text-5xl md:text-7xl font-bold leading-tight mb-6 break-words">{{ $invitation->bride_name ?? 'Anna' }}</h1>
        @if($invitation->wedding_date)
            <p class="text-sm md:text-base text-white/70">{{ $invitation->wedding_date->isoFormat('dddd, D MMMM YYYY') }}</p>
        @endif
        @if($invitation->quote_text)
            <p class="text-sm md:text-base italic text-white/60 mt-4 max-w-lg leading-relaxed">"{{ $invitation->quote_text }}"</p>
        @endif
        <div class="mt-12 animate-bounce">
            <svg class="w-6 h-6 mx-auto text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </div>
</div>

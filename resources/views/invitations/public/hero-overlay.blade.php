<div class="relative h-screen w-full overflow-hidden">
    @php
        $coverUrl = $invitation->getCoverUrl();
        $coverThumb = $invitation->getCoverThumbUrl();
    @endphp
    <div class="absolute inset-0">
        @if($coverUrl)
            <img src="{{ $coverThumb ?: $coverUrl }}" alt="Cover" class="w-full h-full object-cover" loading="lazy">
        @endif
        <div class="absolute inset-0" style="background: linear-gradient(135deg, hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) - 20%)), transparent 50%, hsl(calc(var(--theme-h) + 60), calc(var(--theme-s) - 20%), calc(var(--theme-l) - 10%))); opacity: 0.85;"></div>
    </div>
    <div class="relative z-10 h-full flex flex-col items-center justify-center text-white px-6 text-center">
        @if($invitation->getCoverUrl())
            <div class="w-24 h-24 md:w-32 md:h-32 rounded-full overflow-hidden border-4 border-white/30 shadow-xl mb-6">
                <img src="{{ $invitation->getCoverUrl() }}" alt="Couple" class="w-full h-full object-cover">
            </div>
        @endif
        <div class="px-6 py-3 backdrop-blur-sm bg-white/10 rounded-2xl border border-white/20 mb-4">
            <p class="text-xs md:text-sm tracking-[0.25em] uppercase opacity-80">The Wedding of</p>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-display mb-2 break-words">{{ $invitation->groom_name ?? 'Budi' }}</h1>
        <div class="flex items-center gap-2 md:gap-3 my-2">
            <span class="w-8 md:w-12 h-px bg-white/30"></span>
            <span class="text-base md:text-xl font-display text-rose-200">&amp;</span>
            <span class="w-8 md:w-12 h-px bg-white/30"></span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-display mb-6 break-words">{{ $invitation->bride_name ?? 'Anna' }}</h1>
        @if($invitation->wedding_date)
            <div class="px-5 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20">
                <p class="text-sm">{{ $invitation->wedding_date->isoFormat('dddd, D MMMM YYYY') }}</p>
            </div>
        @endif
        @if($invitation->quote_text)
            <p class="text-sm md:text-base italic opacity-70 mt-4 max-w-md leading-relaxed">"{{ $invitation->quote_text }}"</p>
        @endif
        <div class="mt-8 animate-bounce">
            <svg class="w-6 h-6 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </div>
</div>

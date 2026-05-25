<div class="relative h-screen w-full overflow-hidden">
    @php
        $coverUrl = $invitation->getCoverUrl();
        $videoUrl = $invitation->getFirstMediaUrl('video');
    @endphp
    @if($videoUrl)
        <video autoplay muted loop playsinline poster="{{ $coverUrl }}"
               class="absolute inset-0 w-full h-full object-cover">
            <source src="{{ $videoUrl }}" type="video/mp4">
        </video>
    @elseif($coverUrl)
        <img src="{{ $coverUrl }}" alt="Cover" class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0" style="background: linear-gradient(135deg, hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 10%)), hsl(calc(var(--theme-h) + 60), calc(var(--theme-s) - 20%), calc(var(--theme-l) - 10%)))"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/40"></div>
    <div class="relative z-10 h-full flex flex-col items-center justify-center text-white px-6 text-center">
        <p class="text-xs md:text-sm tracking-[0.3em] uppercase mb-3 opacity-70">The Wedding of</p>
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-display mb-2 break-words">{{ $invitation->groom_name ?? 'Budi' }}</h1>
        <p class="text-lg md:text-2xl font-display mb-1 opacity-80">&amp;</p>
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-display mb-6 break-words">{{ $invitation->bride_name ?? 'Anna' }}</h1>
        @if($invitation->wedding_date)
            <p class="text-sm md:text-base opacity-70">{{ $invitation->wedding_date->isoFormat('dddd, D MMMM YYYY') }}</p>
        @endif
        @if($invitation->quote_text)
            <p class="text-sm md:text-base italic opacity-70 mt-4 max-w-md leading-relaxed">"{{ $invitation->quote_text }}"</p>
        @endif
        <div class="mt-8 animate-bounce">
            <svg class="w-6 h-6 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </div>
</div>

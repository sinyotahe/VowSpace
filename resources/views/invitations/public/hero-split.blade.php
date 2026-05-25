<div class="min-h-screen w-full flex flex-col md:flex-row">
    @php
        $coverThumb = $invitation->getCoverThumbUrl();
        $coverUrl = $coverThumb ?: $invitation->getCoverUrl();
    @endphp
    <div class="md:w-1/2 h-[50vh] md:min-h-screen relative overflow-hidden">
        @if($coverUrl)
            <img src="{{ $coverUrl }}" alt="Cover" class="absolute inset-0 w-full h-full object-cover">
        @else
            <div class="absolute inset-0" style="background: linear-gradient(135deg, hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 10%)), hsl(calc(var(--theme-h) + 60), calc(var(--theme-s) - 20%), calc(var(--theme-l) - 10%)))"></div>
        @endif
        <div class="absolute inset-0 bg-black/20"></div>
    </div>
    <div class="md:w-1/2 min-h-[50vh] md:min-h-screen flex items-center justify-center px-8 py-12">
        <div class="max-w-md text-center md:text-left">
            <p class="text-sm tracking-widest uppercase mb-4 opacity-60" style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">The Wedding of</p>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-1 text-gray-900 break-words">{{ $invitation->groom_name ?? 'Budi' }}</h1>
            <p class="text-base md:text-lg font-medium mb-1 text-gray-500">&amp;</p>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-6 text-gray-900 break-words">{{ $invitation->bride_name ?? 'Anna' }}</h1>
            @if($invitation->wedding_date)
                <p class="text-sm text-gray-500">{{ $invitation->wedding_date->isoFormat('dddd, D MMMM YYYY') }}</p>
            @endif
            @if($invitation->quote_text)
                <p class="text-sm italic text-gray-500 mt-3 leading-relaxed">"{{ $invitation->quote_text }}"</p>
            @endif
            <div class="mt-8 flex justify-center md:justify-start">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white" style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
                    <svg class="w-5 h-5 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

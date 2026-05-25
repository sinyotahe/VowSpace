<section id="event" class="py-16 md:py-20 px-4 md:px-6 bg-gray-50">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Wedding Event</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-12">Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan acara pernikahan</p>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-10">
            <div class="w-16 h-16 mx-auto rounded-full bg-rose-50 flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </div>

            @if($invitation->wedding_date)
                <p class="text-lg md:text-xl font-semibold text-gray-900">{{ $invitation->wedding_date->format('l, d F Y') }}</p>
            @endif
            @if($invitation->wedding_time)
                <p class="text-base text-gray-600 mt-1">{{ \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') }} WIB</p>
            @endif

            <div class="mt-6 space-y-2">
                @if($invitation->venue_name)
                    <p class="text-base font-medium text-gray-800">{{ $invitation->venue_name }}</p>
                @endif
                @if($invitation->venue_address)
                    <p class="text-sm text-gray-500">{{ $invitation->venue_address }}</p>
                @endif
            </div>

            @if($invitation->venue_address)
                <a href="https://maps.google.com/maps?q={{ urlencode($invitation->venue_address) }}" target="_blank" rel="noopener"
                   class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                    Lihat di Google Maps
                </a>
            @endif
        </div>

        @php
            $embedUrl = $invitation->maps_embed_url ?: ($invitation->venue_address ? 'https://maps.google.com/maps?q=' . urlencode($invitation->venue_address) . '&output=embed' : null);
            $mapsUrl = $invitation->venue_address ? 'https://maps.google.com/maps?q=' . urlencode($invitation->venue_address) : null;
        @endphp
        @if($embedUrl)
            <div class="mt-8">
                <div class="aspect-video min-h-[250px] md:min-h-[350px] rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                    <iframe src="{{ $embedUrl }}"
                            width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
                @if($mapsUrl)
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                       class="mt-4 inline-flex items-center gap-2 px-6 py-3 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-xl transition-colors">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                        Buka Google Maps
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

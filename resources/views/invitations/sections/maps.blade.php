<div class="space-y-5">
    <div class="flex items-center gap-3 p-4 bg-blue-50 rounded-xl">
        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
        </svg>
        <p class="text-sm text-blue-700">Peta lokasi acara — preview otomatis dari alamat yang diisi di section Event</p>
    </div>

    <div class="p-4 bg-gray-50 rounded-xl space-y-3">
        <h4 class="text-sm font-semibold text-gray-900">Informasi Tempat</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <p class="text-xs text-gray-500">Tempat</p>
                <p class="text-sm font-medium text-gray-900">{{ $invitation->venue_name ?: 'Belum diisi' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Alamat</p>
                <p class="text-sm text-gray-900">{{ $invitation->venue_address ?: 'Belum diisi' }}</p>
            </div>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Google Maps Embed URL <span class="text-gray-400 font-normal">(opsional)</span></label>
        <input type="url" name="maps_embed_url" value="{{ old('maps_embed_url', $invitation->maps_embed_url) }}"
               placeholder="https://maps.google.com/maps?q=..." 
               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        <p class="text-xs text-gray-400 mt-1">Kosongkan untuk menggunakan embed otomatis dari alamat yang diisi di section Event</p>
    </div>

    @php
        $embedUrl = $invitation->maps_embed_url ?: ($invitation->venue_address ? 'https://maps.google.com/maps?q=' . urlencode($invitation->venue_address) . '&output=embed' : null);
    @endphp
    <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
        @if($embedUrl)
            <iframe src="{{ $embedUrl }}" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
        @else
            <div class="w-full h-full flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                    </svg>
                    <p class="text-sm text-gray-400">Isi alamat di section Event untuk preview peta</p>
                </div>
            </div>
        @endif
    </div>
</div>

<section id="gallery" class="py-16 px-4 md:px-6 bg-white">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Gallery</h2>
            <p class="text-sm text-gray-500">Our Precious Moments</p>
        </div>
        @php $galleries = $invitation->galleries->sortBy('sort_order'); @endphp
        @if($galleries->count())
            <div class="columns-1 sm:columns-2 md:columns-3 gap-3 space-y-3">
                @foreach($galleries as $gallery)
                    <div class="break-inside-avoid rounded-xl overflow-hidden group relative">
                        @if($gallery->type === 'image')
                            <img src="{{ $gallery->getUrl() }}"
                                 alt="Gallery"
                                 class="w-full h-auto object-cover transition-transform duration-300 group-hover:scale-105"
                                 loading="lazy">
                        @elseif($gallery->type === 'video')
                            <video src="{{ $gallery->getUrl() }}" class="w-full h-auto" controls loading="lazy"></video>
                        @endif
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center">
                            <a href="{{ $gallery->getUrl() }}"
                               target="_blank"
                               class="opacity-0 group-hover:opacity-100 p-2 bg-white/90 rounded-full transition-opacity duration-300">
                                <svg class="w-5 h-5 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-400 py-12">No photos yet</p>
        @endif
    </div>
</section>

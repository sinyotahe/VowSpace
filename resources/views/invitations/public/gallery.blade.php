@php $galleries = $invitation->galleries->sortBy('sort_order'); @endphp
@if($galleries->count())
    <section id="gallery" class="py-16 px-4 md:px-6 bg-white">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Gallery</h2>
                <p class="text-sm text-gray-500">Our Precious Moments</p>
            </div>
            <x-lightbox :images="$galleries->where('type', 'image')->map(fn($g) => $g->getUrl())->values()">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($galleries as $gallery)
                        <div class="rounded-xl overflow-hidden group relative aspect-[4/3] cursor-pointer"
                             @if($gallery->type === 'image')
                                 @@click="$el.closest('[x-data]').__x.$data.openAt({{ $loop->index }})"
                             @endif>
                            @if($gallery->type === 'image')
                                <img src="{{ $gallery->getUrl() }}" alt="Gallery" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                            @elseif($gallery->type === 'video')
                                <video src="{{ $gallery->getUrl() }}" class="w-full h-full object-cover" controls loading="lazy"></video>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-lightbox>
        </div>
    </section>
@endif

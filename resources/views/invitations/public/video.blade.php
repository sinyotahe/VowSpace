<section id="video" class="py-16 md:py-20 px-4 md:px-6 bg-gray-50">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Our Video</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-10">Momen spesial yang kami abadikan</p>

        @if($invitation->getFirstMediaUrl('video'))
            <div class="rounded-2xl overflow-hidden shadow-lg">
                <video src="{{ $invitation->getFirstMediaUrl('video') }}" controls class="w-full" style="max-height: 70vh;"></video>
            </div>
        @endif

        @if($invitation->music_url)
            <div class="mt-6">
                <div class="aspect-video rounded-2xl overflow-hidden shadow-lg">
                    <iframe src="{{ $invitation->music_url }}" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        @endif
    </div>
</section>

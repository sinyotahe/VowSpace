<section id="couple" class="py-16 md:py-20 px-4 md:px-6 bg-white">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Bride & Groom</h2>
        <p class="text-sm text-gray-500 mb-10 max-w-md mx-auto">Sepasang insan yang akan melangkah ke jenjang pernikahan</p>

        <div class="space-y-12 md:space-y-0 md:grid md:grid-cols-2 md:gap-10">
            <!-- Groom -->
            <div class="text-center">
                <div class="w-36 h-36 md:w-44 md:h-44 mx-auto rounded-full overflow-hidden mb-6 bg-gray-100 shadow-lg ring-4 ring-white">
                    @if($invitation->getFirstMediaUrl('groom_photo'))
                        <img src="{{ $invitation->getFirstMediaUrl('groom_photo') }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-14 h-14 md:w-18 md:h-18 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        </div>
                    @endif
                </div>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900">{{ $invitation->groom_name ?? 'Budi' }}</h3>
                <p class="text-sm text-gray-500 mt-1">Putra dari {{ $invitation->groom_parents ?? 'Bpk. & Ibu' }}</p>
                <div class="mt-5 max-w-sm mx-auto bg-gray-50 rounded-xl p-5 relative">
                    <svg class="w-6 h-6 text-rose-200 absolute -top-2 -left-2" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                    <p class="text-sm text-gray-600 italic leading-relaxed">"{{ $section->content['groom_quote'] ?? 'Tidak ada kata yang bisa menggambarkan betapa bersyukurnya aku memiliki dia di sisiku.' }}"</p>
                </div>
            </div>

            <!-- Bride -->
            <div class="text-center">
                <div class="w-36 h-36 md:w-44 md:h-44 mx-auto rounded-full overflow-hidden mb-6 bg-gray-100 shadow-lg ring-4 ring-white">
                    @if($invitation->getFirstMediaUrl('bride_photo'))
                        <img src="{{ $invitation->getFirstMediaUrl('bride_photo') }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-14 h-14 md:w-18 md:h-18 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        </div>
                    @endif
                </div>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900">{{ $invitation->bride_name ?? 'Anna' }}</h3>
                <p class="text-sm text-gray-500 mt-1">Putri dari {{ $invitation->bride_parents ?? 'Bpk. & Ibu' }}</p>
                <div class="mt-5 max-w-sm mx-auto bg-gray-50 rounded-xl p-5 relative">
                    <svg class="w-6 h-6 text-rose-200 absolute -top-2 -left-2" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                    <p class="text-sm text-gray-600 italic leading-relaxed">"{{ $section->content['bride_quote'] ?? 'Dia adalah jawaban dari setiap doa yang aku panjatkan.' }}"</p>
                </div>
            </div>
        </div>
    </div>
</section>

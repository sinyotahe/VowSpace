<section id="couple" class="py-16 md:py-20 px-4 md:px-6 bg-white">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Bride & Groom</h2>
        <p class="text-sm text-gray-500 mb-10 md:mb-12 max-w-md mx-auto">Dengan penuh rasa syukur, kami mempersembahkan putra-putri tercinta</p>

        <div class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-10">
            <!-- Groom -->
            <div class="w-full md:w-1/3 text-center">
                <div class="w-32 h-32 md:w-44 md:h-44 mx-auto rounded-full overflow-hidden mb-6 bg-gray-100 shadow-lg ring-4 ring-white">
                    @if($invitation->getFirstMediaUrl('groom_photo'))
                        <img src="{{ $invitation->getFirstMediaUrl('groom_photo') }}" alt="{{ $invitation->groom_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-12 h-12 md:w-16 md:h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        </div>
                    @endif
                </div>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 break-words">{{ $invitation->groom_name }}</h3>
                <p class="text-sm text-gray-500 mt-1">Putra dari</p>
                <p class="text-sm font-medium text-gray-700">{{ $invitation->groom_parents ?? 'Bpk. & Ibu' }}</p>
                <div class="mt-4 flex justify-center gap-3">
                    <span class="px-4 py-1.5 bg-rose-50 text-rose-600 text-xs font-semibold rounded-full">Mempelai Pria</span>
                </div>
            </div>

            <!-- & Divider -->
            <div class="flex items-center justify-center shrink-0">
                <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-rose-50 flex items-center justify-center shadow-sm">
                    <span class="text-xl md:text-2xl text-rose-500 font-semibold">&</span>
                </div>
            </div>

            <!-- Bride -->
            <div class="w-full md:w-1/3 text-center">
                <div class="w-32 h-32 md:w-44 md:h-44 mx-auto rounded-full overflow-hidden mb-6 bg-gray-100 shadow-lg ring-4 ring-white">
                    @if($invitation->getFirstMediaUrl('bride_photo'))
                        <img src="{{ $invitation->getFirstMediaUrl('bride_photo') }}" alt="{{ $invitation->bride_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-12 h-12 md:w-16 md:h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        </div>
                    @endif
                </div>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 break-words">{{ $invitation->bride_name }}</h3>
                <p class="text-sm text-gray-500 mt-1">Putri dari</p>
                <p class="text-sm font-medium text-gray-700">{{ $invitation->bride_parents ?? 'Bpk. & Ibu' }}</p>
                <div class="mt-4 flex justify-center gap-3">
                    <span class="px-4 py-1.5 bg-rose-50 text-rose-600 text-xs font-semibold rounded-full">Mempelai Wanita</span>
                </div>
            </div>
        </div>
    </div>
</section>

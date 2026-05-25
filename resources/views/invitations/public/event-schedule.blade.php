<section id="event" class="py-16 md:py-20 px-4 md:px-6 bg-gray-50">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Wedding Schedule</h2>
            <p class="text-sm text-gray-500 max-w-md mx-auto">Rangkaian acara pernikahan kami</p>
        </div>

        @php
            $schedule = $section->content['schedule'] ?? [
                ['time' => '08:00', 'label' => 'Kedatangan Tamu', 'description' => 'Selamat datang dan registrasi tamu undangan'],
                ['time' => '09:00', 'label' => 'Akad Nikah', 'description' => 'Prosesi akad nikah yang disaksikan oleh keluarga dan kerabat'],
                ['time' => '10:30', 'label' => 'Sesi Foto', 'description' => 'Sesi foto bersama keluarga dan tamu'],
                ['time' => '12:00', 'label' => 'Resepsi & Jamuan', 'description' => 'Hidangan makan siang dan ramah tamah'],
                ['time' => '14:00', 'label' => 'Penutup', 'description' => 'Acara selesai, terima kasih atas kehadirannya'],
            ];
        @endphp

        <div class="relative">
            <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-200"></div>
            <div class="space-y-0">
                @foreach($schedule as $item)
                    <div class="relative flex items-start gap-6 pb-8 last:pb-0">
                        <div class="flex flex-col items-center z-10">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center bg-white shadow-md border-2"
                                 style="border-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
                                <span class="text-xs font-bold" style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">{{ \Carbon\Carbon::parse($item['time'])->format('H:i') }}</span>
                            </div>
                        </div>
                        <div class="flex-1 pt-2">
                            <h4 class="text-base font-semibold text-gray-900">{{ $item['label'] }}</h4>
                            @if($item['description'])
                                <p class="text-sm text-gray-600 mt-0.5 leading-relaxed">{{ $item['description'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if($invitation->venue_name || $invitation->venue_address)
            <div class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-gray-50 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">{{ $invitation->venue_name ?? 'Venue' }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $invitation->venue_address }}</p>
                @if($invitation->venue_address)
                    <a href="https://maps.google.com/maps?q={{ urlencode($invitation->venue_address) }}" target="_blank" rel="noopener"
                       class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 text-white text-sm font-semibold rounded-xl transition-colors"
                       style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                        Buka Google Maps
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

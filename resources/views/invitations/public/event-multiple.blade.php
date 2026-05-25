<section id="event" class="py-16 md:py-20 px-4 md:px-6 bg-gray-50">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Wedding Events</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-10">Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i pada acara:</p>

        @php
            $events = $section->content['events'] ?? [
                ['name' => 'Akad Nikah', 'date' => $invitation->wedding_date?->format('l, d F Y'), 'time' => $invitation->wedding_time ? \Carbon\Carbon::parse($invitation->wedding_time)->format('H:i') . ' WIB' : '08:00 WIB', 'venue' => $invitation->venue_name ?? 'Gedung', 'address' => $invitation->venue_address, 'icon' => 'ring'],
                ['name' => 'Resepsi', 'date' => $invitation->wedding_date?->format('l, d F Y'), 'time' => $invitation->wedding_time ? \Carbon\Carbon::parse($invitation->wedding_time)->addHours(3)->format('H:i') . ' WIB' : '11:00 WIB', 'venue' => $invitation->venue_name ?? 'Gedung', 'address' => $invitation->venue_address, 'icon' => 'celebration'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($events as $event)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 text-left">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4"
                         style="background-color: hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 30%));">
                        @if(($event['icon'] ?? '') === 'celebration')
                            <svg class="w-6 h-6" style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" /></svg>
                        @else
                            <svg class="w-6 h-6" style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" /></svg>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $event['name'] }}</h3>
                    <div class="space-y-2">
                        @if($event['date'])
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                <span>{{ $event['date'] }}</span>
                            </div>
                        @endif
                        @if($event['time'])
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>{{ $event['time'] }}</span>
                            </div>
                        @endif
                        @if($event['venue'])
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                                <span>{{ $event['venue'] }}</span>
                            </div>
                        @endif
                        @if($event['address'])
                            <div class="flex items-start gap-2 text-sm text-gray-500">
                                <svg class="w-4 h-4 shrink-0 text-gray-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                                <span>{{ $event['address'] }}</span>
                            </div>
                        @endif
                    </div>
                    @if($event['address'])
                        <a href="https://maps.google.com/maps?q={{ urlencode($event['address']) }}" target="_blank" rel="noopener"
                           class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold transition-colors"
                           style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                            Lihat Lokasi
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

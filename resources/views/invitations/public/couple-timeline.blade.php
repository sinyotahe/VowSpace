<section id="couple" class="py-16 md:py-20 px-4 md:px-6 bg-white">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Our Journey</h2>
            <p class="text-sm text-gray-500 max-w-md mx-auto">Perjalanan cinta kami menuju hari bahagia</p>
        </div>

        @php
            $timeline = $section->content['timeline'] ?? [
                ['date' => '2020', 'title' => 'Pertama Bertemu', 'description' => 'Kami dipertemukan di sebuah acara yang tidak terduga.', 'icon' => 'meet'],
                ['date' => '2021', 'title' => 'Mulai Dekat', 'description' => 'Dari teman menjadi lebih dari teman.', 'icon' => 'heart'],
                ['date' => '2023', 'title' => 'Bertunangan', 'description' => 'Dengan penuh cinta, kami memutuskan untuk melangkah ke jenjang serius.', 'icon' => 'ring'],
                ['date' => '2024', 'title' => 'Pernikahan', 'description' => 'Hari yang paling dinantikan.', 'icon' => 'wedding'],
            ];
        @endphp

        <div class="space-y-0">
            @foreach($timeline as $index => $item)
                <div class="relative flex items-start gap-6 pb-10 last:pb-0">
                    <!-- Timeline line -->
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 z-10 shadow-md"
                             style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
                            @if(($item['icon'] ?? '') === 'meet')
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                            @elseif(($item['icon'] ?? '') === 'heart')
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z" /></svg>
                            @elseif(($item['icon'] ?? '') === 'ring')
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                            @else
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            @endif
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 w-0.5 bg-gray-200"></div>
                        @endif
                    </div>
                    <!-- Content -->
                    <div class="flex-1 pt-1.5">
                        <span class="text-xs font-semibold uppercase tracking-wider" style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">{{ $item['date'] }}</span>
                        <h4 class="text-base font-semibold text-gray-900 mt-0.5">{{ $item['title'] }}</h4>
                        <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $item['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

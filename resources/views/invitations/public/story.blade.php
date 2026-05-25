<section id="story" class="py-16 md:py-20 px-4 md:px-6 bg-gray-50">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Our Story</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-10">Perjalanan cinta kami</p>

        <div class="space-y-8 text-left">
            @php
                $stories = $section->content['stories'] ?? [
                    ['title' => 'Pertama Bertemu', 'date' => '2020', 'description' => 'Kami pertama kali bertemu di sebuah acara...'],
                    ['title' => 'Mulai Serius', 'date' => '2022', 'description' => 'Hubungan kami semakin serius dan kami memutuskan untuk...'],
                    ['title' => 'Bertunangan', 'date' => '2024', 'description' => 'Akhirnya kami memutuskan untuk melangkah ke jenjang yang lebih serius...'],
                ];
            @endphp

            @foreach($stories as $story)
                <div class="relative pl-8 border-l-2 border-rose-200">
                    <div class="absolute left-0 top-1 -translate-x-1/2 w-4 h-4 rounded-full bg-rose-400 border-2 border-white shadow"></div>
                    <p class="text-xs text-rose-500 font-semibold uppercase tracking-wider">{{ $story['date'] }}</p>
                    <h4 class="text-base font-semibold text-gray-900 mt-1">{{ $story['title'] }}</h4>
                    <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $story['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

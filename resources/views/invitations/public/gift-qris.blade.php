<section id="gift" class="py-16 md:py-20 px-4 md:px-6 bg-white">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Wedding Gift</h2>
        <p class="text-sm text-gray-500 mb-8">Doa restu adalah hadiah terbaik. Namun jika ingin memberi tanda kasih, silakan scan QR di bawah:</p>

        @if($invitation->getFirstMediaUrl('qris_image'))
            <div class="bg-gray-50 rounded-2xl p-6 md:p-10 text-center max-w-sm mx-auto">
                <div class="w-10 h-10 mx-auto rounded-full bg-rose-50 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z" /></svg>
                </div>
                <h4 class="text-base font-semibold text-gray-900 mb-4">QRIS</h4>
                <img src="{{ $invitation->getFirstMediaUrl('qris_image') }}" alt="QRIS" class="w-44 h-44 md:w-52 md:h-52 mx-auto rounded-xl shadow-sm">
                <p class="text-xs text-gray-500 mt-4">Scan QR di atas untuk transfer</p>
            </div>
        @else
            <div class="bg-gray-50 rounded-2xl p-8 text-center max-w-sm mx-auto">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z" /></svg>
                <p class="text-sm text-gray-400">Belum ada QRIS yang diatur</p>
            </div>
        @endif
    </div>
</section>

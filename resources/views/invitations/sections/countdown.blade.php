<div class="space-y-5" x-data="{
    selectedColor: '{{ $invitation->countdown_color ?? 'bg-rose-500' }}',
    showCountdown: {{ $invitation->show_countdown ? 'true' : 'false' }}
}">
    <input type="hidden" name="show_countdown" :value="showCountdown ? '1' : '0'">
    <input type="hidden" name="countdown_color" :value="selectedColor">

    <div class="flex items-center gap-3 p-4 bg-amber-50 rounded-xl">
        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-sm text-amber-700">Countdown akan otomatis menghitung mundur ke tanggal acara</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Warna Tema Countdown</label>
        <div class="flex gap-3">
            @foreach(['bg-rose-500', 'bg-emerald-500', 'bg-blue-500', 'bg-amber-500', 'bg-purple-500', 'bg-gray-900'] as $color)
                <button type="button"
                    @click="selectedColor = '{{ $color }}'"
                    :class="selectedColor === '{{ $color }}' ? 'ring-gray-400' : 'ring-transparent'"
                    class="w-8 h-8 rounded-full {{ $color }} ring-2 ring-offset-2 hover:ring-gray-300 transition-all duration-150">
                </button>
            @endforeach
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tampilkan Countdown</label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" x-model="showCountdown" class="w-4 h-4 text-rose-500 border-gray-300 rounded focus:ring-rose-500">
            <span class="text-sm text-gray-600">Ya, tampilkan countdown di undangan</span>
        </label>
    </div>
</div>

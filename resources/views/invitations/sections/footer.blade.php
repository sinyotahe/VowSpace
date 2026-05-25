<div class="space-y-5" x-data="{
    selectedColor: '{{ $invitation->footer_bg_color ?? 'bg-gray-900' }}'
}">
    <input type="hidden" name="footer_bg_color" :value="selectedColor">

    <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
        <svg class="w-5 h-5 text-gray-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
        <p class="text-sm text-gray-600">Settings untuk bagian footer undangan</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Teks Footer</label>
        <input type="text" name="footer_text" value="{{ old('footer_text', $invitation->footer_text) }}"
               placeholder="Terima kasih telah hadir di hari bahagia kami"
               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Teks Hak Cipta / Watermark</label>
        <input type="text" name="copyright_text" value="{{ old('copyright_text', $invitation->copyright_text) }}"
               placeholder="Made with VowSpace"
               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Warna Background Footer</label>
        <div class="flex gap-3">
            @foreach(['bg-gray-900', 'bg-rose-900', 'bg-slate-800', 'bg-stone-800', 'bg-emerald-900'] as $color)
                <button type="button"
                    @click="selectedColor = '{{ $color }}'"
                    :class="selectedColor === '{{ $color }}' ? 'ring-gray-400' : 'ring-transparent'"
                    class="w-8 h-8 rounded-full {{ $color }} ring-2 ring-offset-2 hover:ring-gray-300 transition-all duration-150">
                </button>
            @endforeach
        </div>
    </div>
</div>

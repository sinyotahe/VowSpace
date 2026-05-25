<div class="space-y-6">
    <div class="flex items-center gap-3 p-4 bg-rose-50 rounded-xl">
        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12V12.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
        </svg>
        <p class="text-sm text-rose-700">Informasi acara pernikahan</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal</label>
            <input type="date" name="wedding_date" value="{{ old('wedding_date', $invitation->wedding_date?->format('Y-m-d')) }}"
                   class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Jam</label>
            <input type="time" name="wedding_time" value="{{ old('wedding_time', $invitation->wedding_time?->format('H:i')) }}"
                   class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Tempat</label>
        <input type="text" name="venue_name" value="{{ old('venue_name', $invitation->venue_name) }}"
               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
               placeholder="Masukkan nama gedung/tempat">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
        <textarea name="venue_address" rows="3" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                  placeholder="Masukkan alamat lengkap">{{ old('venue_address', $invitation->venue_address) }}</textarea>
    </div>
</div>

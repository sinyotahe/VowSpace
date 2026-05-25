<div class="space-y-5">
    <div class="flex items-center gap-3 p-4 bg-amber-50 rounded-xl">
        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
        </svg>
        <p class="text-sm text-amber-700">Tamu dapat memberikan ucapan & doa untuk kalian</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Section</label>
        <input type="text" name="wishes_title" value="{{ old('wishes_title', $invitation->wishes_title) }}"
               placeholder="Wishes & Doa"
               class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Moderasi</label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="wishes_moderation" value="0">
            <input type="checkbox" name="wishes_moderation" value="1"
                   {{ old('wishes_moderation', $invitation->wishes_moderation) ? 'checked' : '' }}
                   class="w-4 h-4 text-rose-500 border-gray-300 rounded focus:ring-rose-500">
            <span class="text-sm text-gray-600">Moderasi ucapan sebelum ditampilkan</span>
        </label>
    </div>
</div>

<div class="space-y-5">
    <div class="flex items-center gap-3 p-4 bg-emerald-50 rounded-xl">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-sm text-emerald-700">Tamu dapat mengkonfirmasi kehadiran mereka</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Batas Konfirmasi</label>
            <input type="date" name="rsvp_deadline" value="{{ old('rsvp_deadline', $invitation->rsvp_deadline?->format('Y-m-d')) }}"
                   class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Pesan untuk Tamu</label>
            <input type="text" name="rsvp_message" value="{{ old('rsvp_message', $invitation->rsvp_message) }}"
                   placeholder="Mohon konfirmasi kehadiran"
                   class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Opsi Makanan</label>
        <div class="space-y-2">
            <label class="flex items-center gap-2">
                <input type="hidden" name="rsvp_show_food_preference" value="0">
                <input type="checkbox" name="rsvp_show_food_preference" value="1"
                       {{ old('rsvp_show_food_preference', $invitation->rsvp_show_food_preference) ? 'checked' : '' }}
                       class="w-4 h-4 text-rose-500 border-gray-300 rounded focus:ring-rose-500">
                <span class="text-sm text-gray-600">Tampilkan opsi preferensi makanan</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="hidden" name="rsvp_show_guest_count" value="0">
                <input type="checkbox" name="rsvp_show_guest_count" value="1"
                       {{ old('rsvp_show_guest_count', $invitation->rsvp_show_guest_count) ? 'checked' : '' }}
                       class="w-4 h-4 text-rose-500 border-gray-300 rounded focus:ring-rose-500">
                <span class="text-sm text-gray-600">Tampilkan jumlah tamu yang dibawa</span>
            </label>
        </div>
    </div>
</div>

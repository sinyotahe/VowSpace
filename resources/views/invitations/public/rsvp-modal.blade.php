@php
    $approvedWishes = \App\Models\Wish::where('invitation_id', $invitation->id)
        ->where('is_approved', true)
        ->latest()
        ->take(20)
        ->get();
@endphp
<section id="rsvp" class="py-16 md:py-20 px-4 md:px-6 bg-white"
    x-data="{
        modalOpen: false,
        name: '',
        phone: '',
        status: '',
        guestCount: 1,
        message: '',
        submitting: false,
        errors: {},
        wishName: '',
        wishMessage: '',
        wishSubmitting: false,
        wishErrors: {},
        wishes: {{ json_encode($approvedWishes->map(fn($w) => ['name' => $w->name, 'message' => $w->message, 'emoji' => $w->emoji, 'initial' => substr($w->name, 0, 1)])->values()->all(), JSON_HEX_APOS | JSON_HEX_QUOT) }},
        async submit() {
            this.submitting = true
            this.errors = {}
            try {
                const res = await fetch('{{ str_replace("'", "\u0027", route('invitations.rsvp', $invitation->slug)) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ str_replace("'", "\u0027", csrf_token()) }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new URLSearchParams({
                        name: this.name,
                        phone: this.phone,
                        status: this.status,
                        guest_count: this.guestCount,
                        message: this.message,
                        website: '',
                    })
                })
                const data = await res.json()
                if (!res.ok) {
                    if (res.status === 422) this.errors = data.errors || {}
                    return
                }
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: data.message } }))
                this.name = ''
                this.phone = ''
                this.status = ''
                this.guestCount = 1
                this.message = ''
                this.errors = {}
                this.modalOpen = false
            } catch (e) {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Terjadi kesalahan. Coba lagi.' } }))
            } finally {
                this.submitting = false
            }
        },
        async submitWish() {
            this.wishSubmitting = true
            this.wishErrors = {}
            try {
                const res = await fetch('{{ str_replace("'", "\u0027", route('invitations.wishes', $invitation->slug)) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ str_replace("'", "\u0027", csrf_token()) }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new URLSearchParams({
                        name: this.wishName,
                        message: this.wishMessage,
                        website: '',
                    })
                })
                const data = await res.json()
                if (!res.ok) {
                    if (res.status === 422) this.wishErrors = data.errors || {}
                    return
                }
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: data.message } }))
                this.wishes.unshift({ name: this.wishName, message: this.wishMessage, emoji: null, initial: this.wishName.charAt(0) })
                this.wishName = ''
                this.wishMessage = ''
                this.wishErrors = {}
            } catch (e) {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Terjadi kesalahan. Coba lagi.' } }))
            } finally {
                this.wishSubmitting = false
            }
        }
    }">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">RSVP & Ucapan</h2>
        <p class="text-sm text-gray-500 mb-8">Konfirmasi kehadiran dan kirimkan doa/ucapan untuk kami</p>

        <!-- Trigger Button -->
        <button @click="modalOpen = true"
                class="inline-flex items-center gap-2 px-8 py-3.5 text-white text-sm font-semibold rounded-xl transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]"
                style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Konfirmasi Kehadiran
        </button>

        <!-- Modal Overlay -->
        <div x-show="modalOpen" x-cloak
             class="fixed inset-0 z-[70] flex items-center justify-center p-4"
             @click.self="modalOpen = false">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl p-6 md:p-8 w-full max-w-lg max-h-[90vh] overflow-y-auto"
                 @keydown.escape.window="modalOpen = false">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Kehadiran</h3>
                    <button @click="modalOpen = false" class="p-1 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-4 text-left">
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" x-model="name" required
                               class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                               :class="errors.name ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        <template x-if="errors.name"><p class="mt-1 text-xs text-red-600" x-text="errors.name[0]"></p></template>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="text" x-model="phone"
                               class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                               :class="errors.phone ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        <template x-if="errors.phone"><p class="mt-1 text-xs text-red-600" x-text="errors.phone[0]"></p></template>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kehadiran</label>
                        <select x-model="status" required
                                class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                :class="errors.status ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                            <option value="">Pilih konfirmasi</option>
                            <option value="attending">Hadir</option>
                            <option value="not_attending">Tidak Hadir</option>
                        </select>
                        <template x-if="errors.status"><p class="mt-1 text-xs text-red-600" x-text="errors.status[0]"></p></template>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tamu</label>
                        <input type="number" x-model="guestCount" min="1" max="10"
                               class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                               :class="errors.guest_count ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        <template x-if="errors.guest_count"><p class="mt-1 text-xs text-red-600" x-text="errors.guest_count[0]"></p></template>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pesan (opsional)</label>
                        <textarea x-model="message" rows="2"
                                  class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                  :class="errors.message ? 'border-red-400 bg-red-50' : 'border-gray-300'"></textarea>
                        <template x-if="errors.message"><p class="mt-1 text-xs text-red-600" x-text="errors.message[0]"></p></template>
                    </div>
                    <button type="submit" :disabled="submitting"
                            class="w-full py-3 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-50"
                            :style="'background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))'">
                        <span x-show="!submitting">Kirim Konfirmasi</span>
                        <span x-show="submitting">Mengirim...</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Divider -->
        <div class="flex items-center gap-4 mt-8 mb-6">
            <span class="flex-1 h-px bg-gray-200"></span>
            <span class="text-sm text-gray-400">atau</span>
            <span class="flex-1 h-px bg-gray-200"></span>
        </div>

        <!-- Wish Form -->
        <form @submit.prevent="submitWish" class="bg-white rounded-2xl p-5 md:p-8 text-left space-y-4 shadow-sm border border-gray-100">
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" x-model="wishName" required
                       class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                       :class="wishErrors.name ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                <template x-if="wishErrors.name"><p class="mt-1 text-xs text-red-600" x-text="wishErrors.name[0]"></p></template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ucapan & Doa</label>
                <textarea x-model="wishMessage" required rows="3"
                          class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                          :class="wishErrors.message ? 'border-red-400 bg-red-50' : 'border-gray-300'"></textarea>
                <template x-if="wishErrors.message"><p class="mt-1 text-xs text-red-600" x-text="wishErrors.message[0]"></p></template>
            </div>
            <button type="submit" :disabled="wishSubmitting"
                    class="w-full py-3 text-white text-sm font-semibold rounded-xl transition-colors disabled:opacity-50"
                    :style="'background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))'">
                <span x-show="!wishSubmitting">Kirim Ucapan</span>
                <span x-show="wishSubmitting">Mengirim...</span>
            </button>
        </form>

        <!-- Wishes List -->
        <div class="mt-8 text-left">
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-6">Ucapan & Doa untuk Kami</h3>
            <template x-if="!wishes.length">
                <p class="text-sm text-gray-400 text-center">Belum ada ucapan. Jadilah yang pertama!</p>
            </template>
            <div class="max-h-96 overflow-y-auto space-y-3 pr-1">
                <template x-for="wish in wishes" :key="wish.name + wish.message">
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-7 h-7 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                                <span class="text-xs font-bold text-rose-600" x-text="wish.initial"></span>
                            </div>
                            <span class="text-sm font-medium text-gray-900" x-text="wish.name"></span>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed" x-text="wish.message"></p>
                        <template x-if="wish.emoji">
                            <span class="mt-1 inline-block text-lg" x-text="wish.emoji"></span>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

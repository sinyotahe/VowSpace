@php
    $approvedWishes = \App\Models\Wish::where('invitation_id', $invitation->id)
        ->where('is_approved', true)
        ->latest()
        ->take(20)
        ->get();
@endphp
<section id="rsvp" class="py-16 md:py-20 px-4 md:px-6 bg-white">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">RSVP & Ucapan</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-10">Konfirmasi kehadiran dan kirimkan doa/ucapan untuk kami</p>

        <!-- RSVP Form -->
        <form x-data="{
            name: '',
            phone: '',
            status: '',
            guestCount: 1,
            message: '',
            submitting: false,
            errors: {},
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
                } catch (e) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Terjadi kesalahan. Coba lagi.' } }))
                } finally {
                    this.submitting = false
                }
            }
        }" @submit.prevent="submit" class="bg-gray-50 rounded-2xl p-5 md:p-8 text-left space-y-5 mb-8">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" x-model="name" required
                       class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                       :class="errors.name ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                       placeholder="Masukkan nama Anda">
                <template x-if="errors.name">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.name[0]"></p>
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon</label>
                <input type="text" x-model="phone"
                       class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                       :class="errors.phone ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                       placeholder="0812xxxxxx">
                <template x-if="errors.phone">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.phone[0]"></p>
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Kehadiran</label>
                <select x-model="status" required
                        class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                        :class="errors.status ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                    <option value="">Pilih konfirmasi</option>
                    <option value="attending">Hadir</option>
                    <option value="not_attending">Tidak Hadir</option>
                </select>
                <template x-if="errors.status">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.status[0]"></p>
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah Tamu</label>
                <input type="number" x-model="guestCount" min="1" max="10"
                       class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                       :class="errors.guest_count ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                <template x-if="errors.guest_count">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.guest_count[0]"></p>
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Pesan (opsional)</label>
                <textarea x-model="message" rows="3"
                          class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                          :class="errors.message ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                          placeholder="Tulis pesan untuk kami..."></textarea>
                <template x-if="errors.message">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.message[0]"></p>
                </template>
            </div>
            <button type="submit" :disabled="submitting"
                    class="w-full py-3.5 md:py-3 bg-rose-500 hover:bg-rose-600 disabled:bg-rose-300 text-white text-sm font-semibold rounded-xl transition-colors">
                <span x-show="!submitting">Kirim Konfirmasi</span>
                <span x-show="submitting">Mengirim...</span>
            </button>
        </form>

        <!-- Divider -->
        <div class="flex items-center gap-4 mb-8">
            <span class="flex-1 h-px bg-gray-200"></span>
            <span class="text-sm text-gray-400">atau</span>
            <span class="flex-1 h-px bg-gray-200"></span>
        </div>

        <!-- Wish Form -->
        <form x-data="{
            name: '',
            message: '',
            submitting: false,
            errors: {},
            async submit() {
                this.submitting = true
                this.errors = {}
                try {
                    const res = await fetch('{{ str_replace("'", "\u0027", route('invitations.wishes', $invitation->slug)) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ str_replace("'", "\u0027", csrf_token()) }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: new URLSearchParams({
                            name: this.name,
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
                    this.message = ''
                    this.errors = {}
                } catch (e) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: 'Terjadi kesalahan. Coba lagi.' } }))
                } finally {
                    this.submitting = false
                }
            }
        }" @submit.prevent="submit" class="bg-white rounded-2xl p-5 md:p-8 text-left space-y-4 shadow-sm border border-gray-100">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama</label>
                <input type="text" x-model="name" required
                       class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                       :class="errors.name ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                       placeholder="Nama Anda">
                <template x-if="errors.name">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.name[0]"></p>
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ucapan & Doa</label>
                <textarea x-model="message" required rows="4"
                          class="w-full px-4 py-3 md:py-2.5 text-base border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150"
                          :class="errors.message ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                          placeholder="Tulis ucapan dan doa untuk kedua mempelai..."></textarea>
                <template x-if="errors.message">
                    <p class="mt-1 text-xs text-red-600" x-text="errors.message[0]"></p>
                </template>
            </div>
            <button type="submit" :disabled="submitting"
                    class="w-full py-3.5 md:py-3 bg-rose-500 hover:bg-rose-600 disabled:bg-rose-300 text-white text-sm font-semibold rounded-xl transition-colors">
                <span x-show="!submitting">Kirim Ucapan</span>
                <span x-show="submitting">Mengirim...</span>
            </button>
        </form>

        <!-- Wishes List -->
        <div class="mt-10 text-left"
             x-data="{
                wishes: {{ json_encode($approvedWishes->map(fn($w) => ['name' => $w->name, 'message' => $w->message, 'emoji' => $w->emoji, 'initial' => substr($w->name, 0, 1)])->values()->all(), JSON_HEX_APOS | JSON_HEX_QUOT) }}
             }">
            <h3 class="text-lg font-semibold text-gray-900 text-center mb-6">Ucapan & Doa untuk Kami</h3>

            <template x-if="!wishes.length">
                <p class="text-sm text-gray-400 text-center">Belum ada ucapan. Jadilah yang pertama!</p>
            </template>

            <div class="max-h-96 overflow-y-auto space-y-4 pr-1">
                <template x-for="wish in wishes" :key="wish.name + wish.message">
                    <div class="bg-white rounded-xl p-4 md:p-5 shadow-sm border border-gray-100">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                                <span class="text-xs font-bold text-rose-600" x-text="wish.initial"></span>
                            </div>
                            <span class="text-sm font-medium text-gray-900" x-text="wish.name"></span>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed" x-text="wish.message"></p>
                        <template x-if="wish.emoji">
                            <span class="mt-2 inline-block text-lg" x-text="wish.emoji"></span>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

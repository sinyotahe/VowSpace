<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3 sm:gap-4">
            <a href="{{ route('invitations.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150 shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-lg sm:text-xl font-semibold text-gray-900 leading-tight">{{ __('Buat Undangan Baru') }}</h2>
        </div>
    </x-slot>

    @php
        $currentPlan = \App\Models\Subscription::where('user_id', Auth::id())->where('status', 'active')->value('plan') ?? 'free';
        $hasPremium = in_array($currentPlan, ['premium', 'exclusive']);
    @endphp

    <form x-data="{
        step: 1,
        selectedTemplate: null,
        loading: false,
        errors: {},
        hasPremium: {{ $hasPremium ? 'true' : 'false' }},
        form: {
            brideName: '',
            groomName: '',
            weddingDate: '',
            weddingTime: '',
            venue: '',
            venueAddress: '',
        },
        templates: {{ Js::from($tplData) }},
        submitCreate() {
            this.loading = true
            this.errors = {}
            const formData = new URLSearchParams()
            if (this.selectedTemplate) formData.set('template_id', this.selectedTemplate)
            formData.set('bride_name', this.form.brideName)
            formData.set('groom_name', this.form.groomName)
            formData.set('wedding_date', this.form.weddingDate)
            formData.set('wedding_time', this.form.weddingTime)
            formData.set('venue_name', this.form.venue)
            formData.set('venue_address', this.form.venueAddress)
            fetch('{{ route('invitations.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData.toString()
            })
            .then(async r => {
                const data = await r.json()
                if (!r.ok) throw data
                return data
            })
            .then(data => {
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'success', message: data.message}}))
                setTimeout(() => { window.location.href = data.redirect }, 500)
            })
            .catch(err => {
                this.loading = false
                if (err.errors) {
                    this.errors = err.errors
                    if (err.errors.template_id) this.step = 1
                    else if (err.errors.bride_name || err.errors.groom_name) this.step = 2
                    else if (err.errors.wedding_date || err.errors.wedding_time || err.errors.venue_name || err.errors.venue_address) this.step = 3
                    return
                }
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'error', message: err.message || 'Terjadi kesalahan'}}))
            })
        }
    }" @submit.prevent="submitCreate">
        <!-- Steps indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-center gap-0">
                <template x-for="(s, i) in ['Pilih Template', 'Data Pasangan', 'Info Acara']" :key="i">
                    <div class="flex items-center">
                        <div class="flex items-center gap-2">
                            <div :class="step >= i + 1 ? 'bg-rose-500 text-white' : 'bg-gray-200 text-gray-500'" class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold transition-colors duration-200">
                                <template x-if="step > i + 1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                </template>
                                <template x-if="step <= i + 1">
                                    <span x-text="i + 1"></span>
                                </template>
                            </div>
                            <span class="text-sm font-medium hidden sm:block" :class="step >= i + 1 ? 'text-gray-900' : 'text-gray-400'" x-text="s"></span>
                        </div>
                        <template x-if="i < 2">
                            <div :class="step > i + 1 ? 'bg-rose-300' : 'bg-gray-200'" class="w-12 sm:w-20 h-0.5 mx-2 transition-colors duration-200"></div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- Error summary -->
        <div x-show="Object.keys(errors).length" x-cloak class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
            <p class="text-sm font-semibold text-red-700 mb-1">Mohon perbaiki kesalahan berikut:</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                <template x-for="(msgs, field) in errors" :key="field">
                    <template x-for="msg in msgs" :key="msg">
                        <li x-text="msg"></li>
                    </template>
                </template>
            </ul>
        </div>

        <!-- Step 1: Choose Template -->
        <div x-show="step === 1">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Template</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <template x-for="tpl in templates" :key="tpl.id">
                    <div @click="if(!tpl.premium || hasPremium) selectedTemplate = tpl.id"
                         :class="selectedTemplate === tpl.id ? 'ring-2 ring-rose-500 border-rose-500' : 'border-gray-200 hover:border-gray-300'"
                         class="relative bg-white rounded-xl border overflow-hidden cursor-pointer transition-all duration-150"
                         :class="tpl.premium && !hasPremium ? 'opacity-70 cursor-not-allowed' : ''">
                        <div class="aspect-[3/4] bg-gradient-to-br" :class="tpl.color"></div>

                        <!-- Premium lock overlay -->
                        <template x-if="tpl.premium && !hasPremium">
                            <div class="absolute inset-0 bg-white/60 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto text-amber-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                                    <p class="text-xs text-gray-600 font-medium">Upgrade</p>
                                </div>
                            </div>
                        </template>

                        <div class="p-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-900" x-text="tpl.name"></span>
                                <template x-if="tpl.premium">
                                    <span class="text-xs font-medium text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded">PRO</span>
                                </template>
                            </div>
                            <span class="text-xs text-gray-500" x-text="tpl.category"></span>
                            <template x-if="selectedTemplate === tpl.id && tpl.sections">
                                <div class="mt-2 flex flex-wrap gap-1">
                                    <template x-for="section in tpl.sections" :key="section">
                                        <span class="inline-block text-[10px] font-medium text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded whitespace-nowrap" x-text="section.charAt(0).toUpperCase() + section.slice(1)"></span>
                                    </template>
                                </div>
                            </template>
                        </div>
                        <template x-if="selectedTemplate === tpl.id">
                            <div class="absolute top-2 right-2 w-6 h-6 bg-rose-500 rounded-full flex items-center justify-center" style="z-index:1">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
            <div class="mt-6 flex justify-end">
                <button @click="if(selectedTemplate) step = 2" :disabled="!selectedTemplate" type="button" class="px-6 py-2.5 bg-rose-500 hover:bg-rose-600 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                    Lanjutkan
                </button>
            </div>
        </div>

        <!-- Step 2: Couple Data -->
        <div x-show="step === 2">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Pasangan</h3>
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Mempelai Pria</label>
                        <input type="text" x-model="form.groomName" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        <p x-show="errors.groom_name" x-text="errors.groom_name?.[0]" class="text-xs text-red-500 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Mempelai Wanita</label>
                        <input type="text" x-model="form.brideName" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        <p x-show="errors.bride_name" x-text="errors.bride_name?.[0]" class="text-xs text-red-500 mt-1"></p>
                    </div>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <button @click="step = 1" type="button" class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">Kembali</button>
                <button @click="step = 3" type="button" class="px-6 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                    Lanjutkan
                </button>
            </div>
        </div>

        <!-- Step 3: Event Info -->
        <div x-show="step === 3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Acara</h3>
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Akad</label>
                        <input type="date" x-model="form.weddingDate" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        <p x-show="errors.wedding_date" x-text="errors.wedding_date?.[0]" class="text-xs text-red-500 mt-1"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Waktu Akad</label>
                        <input type="time" x-model="form.weddingTime" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        <p x-show="errors.wedding_time" x-text="errors.wedding_time?.[0]" class="text-xs text-red-500 mt-1"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi / Gedung</label>
                    <input type="text" x-model="form.venue" placeholder="Nama gedung atau lokasi" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                    <p x-show="errors.venue_name" x-text="errors.venue_name?.[0]" class="text-xs text-red-500 mt-1"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Lengkap</label>
                    <textarea x-model="form.venueAddress" rows="2" placeholder="Alamat lengkap lokasi acara" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"></textarea>
                    <p x-show="errors.venue_address" x-text="errors.venue_address?.[0]" class="text-xs text-red-500 mt-1"></p>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <button @click="step = 2" type="button" class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">Kembali</button>
                <button type="submit" :disabled="loading"
                        class="px-6 py-2.5 bg-rose-500 hover:bg-rose-600 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-lg transition-colors duration-150 inline-flex items-center gap-2">
                    <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    <span x-text="loading ? 'Menyimpan...' : 'Buat Undangan'"></span>
                </button>
            </div>
        </div>
    </form>
</x-app-layout>

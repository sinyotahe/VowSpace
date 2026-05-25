<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start sm:items-center gap-3 sm:gap-4">
            <a href="{{ route('invitations.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150 shrink-0 mt-0.5 sm:mt-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div class="min-w-0">
                <h2 class="text-lg sm:text-xl font-semibold text-gray-900 leading-tight truncate">{{ __('Edit Undangan') }}</h2>
                <p class="text-xs sm:text-sm text-gray-500 truncate">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</p>
            </div>
        </div>
    </x-slot>

    @php
        $themeColors = [
            'rose' => ['h' => 339, 's' => 90, 'l' => 50, 'label' => 'Rose'],
            'pink' => ['h' => 340, 's' => 82, 'l' => 52, 'label' => 'Pink'],
            'red' => ['h' => 0, 's' => 84, 'l' => 60, 'label' => 'Red'],
            'orange' => ['h' => 24, 's' => 95, 'l' => 53, 'label' => 'Orange'],
            'amber' => ['h' => 42, 's' => 96, 'l' => 50, 'label' => 'Amber'],
            'emerald' => ['h' => 160, 's' => 84, 'l' => 39, 'label' => 'Emerald'],
            'teal' => ['h' => 180, 's' => 80, 'l' => 42, 'label' => 'Teal'],
            'cyan' => ['h' => 200, 's' => 90, 'l' => 50, 'label' => 'Cyan'],
            'blue' => ['h' => 220, 's' => 90, 'l' => 50, 'label' => 'Blue'],
            'indigo' => ['h' => 240, 's' => 80, 'l' => 55, 'label' => 'Indigo'],
            'purple' => ['h' => 280, 's' => 80, 'l' => 55, 'label' => 'Purple'],
            'violet' => ['h' => 300, 's' => 70, 'l' => 55, 'label' => 'Violet'],
        ];
        $fonts = [
            'figtree' => ['label' => 'Figtree (Modern Sans)', 'family' => "'Figtree', sans-serif", 'url' => 'figtree:300,400,500,600,700'],
            'playfair-display,inter' => ['label' => 'Playfair + Inter (Luxury)', 'family' => "'Playfair Display', 'Inter', serif", 'url' => 'playfair-display:400,500,600,700|inter:300,400,500'],
            'cormorant-garamond,source-sans-3' => ['label' => 'Cormorant + Source Sans (Romantic)', 'family' => "'Cormorant Garamond', 'Source Sans 3', serif", 'url' => 'cormorant-garamond:400,500,600,700|source-sans-3:300,400,500'],
            'lora,inter' => ['label' => 'Lora + Inter (Elegant)', 'family' => "'Lora', 'Inter', serif", 'url' => 'lora:400,500,600|inter:300,400,500'],
            'poppins' => ['label' => 'Poppins (Modern)', 'family' => "'Poppins', sans-serif", 'url' => 'poppins:300,400,500,600,700'],
            'dm-serif-display,dm-sans' => ['label' => 'DM Serif + DM Sans (Editorial)', 'family' => "'DM Serif Display', 'DM Sans', serif", 'url' => 'dm-serif-display:400|dm-sans:300,400,500'],
        ];
        $sectionMeta = [
            ['id' => 'hero', 'name' => 'Hero / Cover', 'icon' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z'],
            ['id' => 'couple', 'name' => 'Profil Pasangan', 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['id' => 'event', 'name' => 'Info Acara', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
            ['id' => 'countdown', 'name' => 'Countdown', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['id' => 'story', 'name' => 'Love Story', 'icon' => 'M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z'],
            ['id' => 'gallery', 'name' => 'Galeri Foto', 'icon' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
            ['id' => 'video', 'name' => 'Video', 'icon' => 'M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9.75a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H4.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25z'],
            ['id' => 'rsvp', 'name' => 'RSVP', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['id' => 'wishes', 'name' => 'Ucapan', 'icon' => 'M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
            ['id' => 'gift', 'name' => 'Hadiah', 'icon' => 'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['id' => 'maps', 'name' => 'Lokasi / Maps', 'icon' => 'M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z'],
            ['id' => 'footer', 'name' => 'Footer', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ];

        if ($invitation->template) {
            $supported = app(\App\Services\TemplateMetadataService::class)->getSupportedSections($invitation->template);
            $sectionMeta = array_values(array_filter($sectionMeta, fn($m) => in_array($m['id'], $supported)));
        }
    @endphp

    @php
        $alpineSections = $invitation->sections->map(fn($s) => [
            'key' => $s->section_key,
            'enabled' => $s->is_enabled,
            'order' => $s->sort_order,
            'layout' => $s->layout,
            'animation' => $s->animation,
        ])->keyBy('key');
    @endphp

    <div x-data="{
        sections: {{ json_encode($alpineSections, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }},
        activeSection: 'hero',
        themeColor: '{{ str_replace("'", "\u0027", $invitation->theme_color ?? 'rose') }}',
        fontFamily: '{{ str_replace("'", "\u0027", $invitation->font_family ?? 'figtree') }}',
        bgPattern: '{{ str_replace("'", "\u0027", $invitation->background_pattern ?? 'none') }}',
        musicUrl: '{{ str_replace("'", "\u0027", $invitation->getMusicUrl()) }}',
        musicUploading: false,
        uploadMusic(event) {
            const file = event.target.files[0]
            if (!file) return
            this.musicUploading = true
            const formData = new FormData()
            formData.append('file', file)
            fetch('{{ route('invitations.media.upload', [$invitation, 'music']) }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) this.musicUrl = data.url + '?t=' + Date.now()
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: data.success ? 'success' : 'error', message: data.success ? 'Musik berhasil diupload' : 'Upload gagal'}}))
            })
            .catch(() => { window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'error', message: 'Upload gagal'}})) })
            .finally(() => { this.musicUploading = false; event.target.value = '' })
        },
        removeMusic() {
            if (!confirm('Hapus musik ini?')) return
            fetch('{{ route('invitations.media.delete', [$invitation, 'music']) }}', {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(r => r.json())
            .then(data => { if (data.success) this.musicUrl = '' })
        },
        preview: false,
        loading: false,
        saving: false,
        errors: {},
        isPublished: {{ $invitation->status === 'published' ? 'true' : 'false' }},
        dragKey: null,
        get orderedSections() {
            return Object.values(this.sections).sort((a, b) => a.order - b.order)
        },
        toggleSection(key) {
            this.sections[key].enabled = !this.sections[key].enabled
        },
        dragStart(key) {
            this.dragKey = key
        },
        dragOver(key) {
            if (!this.dragKey || this.dragKey === key) return
            const from = this.sections[this.dragKey]
            const to = this.sections[key]
            const temp = from.order
            from.order = to.order
            to.order = temp
            this.dragKey = key
        },
        dragEnd() {
            this.dragKey = null
        },
        submitUpdate() {
            this.loading = true
            this.saving = true
            this.errors = {}
            const form = this.$refs.form
            const formData = new FormData(form)
            formData.append('sections', JSON.stringify(this.sections))
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            })
            .then(async r => {
                const data = await r.json()
                if (!r.ok) throw data
                return data
            })
            .then(data => {
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'success', message: data.message}}))
            })
            .catch(err => {
                console.error('[VowSpace] Submit error:', err)
                if (err.errors) {
                    this.errors = err.errors
                    return
                }
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'error', message: err.message || 'Terjadi kesalahan'}}))
            })
            .finally(() => {
                this.loading = false
                this.saving = false
            })
        },
        submitPublish() {
            this.loading = true
            fetch('{{ route('invitations.publish', $invitation) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new URLSearchParams({_method: 'PUT'})
            })
            .then(async r => {
                const data = await r.json()
                if (!r.ok) throw data
                return data
            })
            .then(data => {
                this.isPublished = true
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'success', message: data.message}}))
            })
            .catch(err => {
                console.error('[VowSpace] Publish error:', err)
                window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'error', message: err.message || 'Terjadi kesalahan'}}))
            })
            .finally(() => { this.loading = false })
        }
    }">
        <!-- Sub Navigation -->
        <div class="mb-6 flex gap-1 md:gap-2 overflow-x-auto pb-2 -mx-4 sm:-mx-6 px-4 sm:px-6 lg:mx-0 lg:px-0">
            <a href="{{ route('guests.index', $invitation) }}" class="flex items-center gap-1.5 md:gap-2 px-2.5 md:px-4 py-1.5 md:py-2 text-[12px] md:text-sm font-medium rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 whitespace-nowrap shrink-0">
                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                Tamu
            </a>
            <a href="{{ route('galleries.index', $invitation) }}" class="flex items-center gap-1.5 md:gap-2 px-2.5 md:px-4 py-1.5 md:py-2 text-[12px] md:text-sm font-medium rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 whitespace-nowrap shrink-0">
                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                Galeri
            </a>
            <a href="{{ route('rsvps.index', $invitation) }}" class="flex items-center gap-1.5 md:gap-2 px-2.5 md:px-4 py-1.5 md:py-2 text-[12px] md:text-sm font-medium rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 whitespace-nowrap shrink-0">
                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                RSVP
            </a>
            <a href="{{ route('wishes.index', $invitation) }}" class="flex items-center gap-1.5 md:gap-2 px-2.5 md:px-4 py-1.5 md:py-2 text-[12px] md:text-sm font-medium rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 whitespace-nowrap shrink-0">
                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375" /></svg>
                Ucapan
            </a>
            <a href="{{ route('analytics.index', $invitation) }}" class="flex items-center gap-1.5 md:gap-2 px-2.5 md:px-4 py-1.5 md:py-2 text-[12px] md:text-sm font-medium rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 whitespace-nowrap shrink-0">
                <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                Analytics
            </a>
        </div>

        <form action="{{ route('invitations.update', $invitation) }}" method="POST" enctype="multipart/form-data" x-ref="form" @submit.prevent="submitUpdate">
            @csrf @method('PUT')
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="lg:w-64 shrink-0" x-data="{ showSections: window.innerWidth >= 1024 }">
                    <button @click="showSections = !showSections" type="button"
                            class="lg:hidden flex items-center gap-2 w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors mb-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <span x-text="showSections ? 'Sembunyikan Section' : 'Tampilkan Section'"></span>
                        <svg class="w-4 h-4 ml-auto transition-transform" :class="showSections ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div x-show="showSections" x-cloak>
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden lg:sticky lg:top-24">
                        <div class="p-4 border-b border-gray-200 hidden lg:block">
                            <h3 class="text-sm font-semibold text-gray-900">Sections</h3>
                        </div>
                        <nav class="p-2 space-y-0.5 max-h-[calc(100vh-12rem)] overflow-y-auto">
                            <button type="button" @click="activeSection = 'theme'; preview = false; errors = {}"
                                    :class="activeSection === 'theme' ? 'bg-rose-50 text-rose-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
                                    class="flex items-center gap-2 w-full px-2 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150 text-left mb-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 005.304 0l6.401-6.402M6.75 21A3.75 3.75 0 013 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 003.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072" />
                                </svg>
                                <span>Tema & Font</span>
                            </button>
                            <div class="border-t border-gray-100 pt-2 mt-1">
                                <p class="px-2 pb-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Sections</p>
                            </div>
                            <template x-for="section in orderedSections" :key="section.key">
                                <div class="flex items-center gap-1 group"
                                     draggable="true"
                                     @dragstart="dragStart(section.key)"
                                     @dragover.prevent="dragOver(section.key)"
                                     @dragend="dragEnd">
                                    <svg class="w-4 h-4 shrink-0 text-gray-300 cursor-grab opacity-0 group-hover:opacity-100 transition-opacity"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                    </svg>
                                    <button type="button" @click="activeSection = section.key; preview = false; errors = {}"
                                            :class="activeSection === section.key ? 'bg-rose-50 text-rose-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'"
                                            class="flex items-center gap-2 flex-1 w-full px-2 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150 text-left">
                                        <template x-for="meta in {{ json_encode($sectionMeta) }}.filter(m => m.id === section.key)">
                                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" :d="meta.icon" />
                                            </svg>
                                        </template>
                                        <template x-for="meta in {{ json_encode($sectionMeta) }}.filter(m => m.id === section.key)">
                                            <span x-text="meta.name" :class="!section.enabled ? 'text-gray-400 line-through' : ''"></span>
                                        </template>
                                    </button>
                                    <button type="button" @click="toggleSection(section.key)"
                                            :class="section.enabled ? 'text-green-500' : 'text-gray-300'"
                                            class="p-1.5 rounded-lg hover:bg-gray-100 transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </nav>
                    </div>
                    </div>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-6 border-b border-gray-200 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h3 class="text-lg font-semibold text-gray-900">Edit Undangan</h3>
                                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full" x-text="activeSection"></span>
                            </div>
                            <button type="button" @click="preview = !preview" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span x-text="preview ? 'Edit' : 'Preview'"></span>
                            </button>
                        </div>

                        <div class="p-4 sm:p-6">
                            <!-- Validation errors (Alpine) -->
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

                            <!-- Validation errors (fallback for non-AJAX submit) -->
                            @if($errors->any())
                                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                                    <p class="text-sm font-semibold text-red-700 mb-1">Mohon perbaiki kesalahan berikut:</p>
                                    <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div x-show="!preview">
                                <div x-show="activeSection === 'theme'" x-cloak class="space-y-5">
                                    <div class="flex items-center gap-3 p-4 bg-rose-50 rounded-xl">
                                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 005.304 0l6.401-6.402M6.75 21A3.75 3.75 0 013 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 003.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072" />
                                        </svg>
                                        <p class="text-sm text-rose-700">Sesuaikan tampilan undangan dengan tema dan font favoritmu</p>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">Warna Tema</label>
                                        <input type="hidden" name="theme_color" :value="themeColor">
                                        <div class="flex flex-wrap gap-3">
                                            @foreach($themeColors as $key => $color)
                                                <button type="button"
                                                    @click="themeColor = '{{ $key }}'"
                                                    :class="themeColor === '{{ $key }}' ? 'ring-gray-800 scale-110' : 'ring-transparent'"
                                                    class="w-9 h-9 rounded-full ring-2 ring-offset-2 hover:scale-110 transition-all duration-150"
                                                    style="background: hsl({{ $color['h'] }}, {{ $color['s'] }}%, {{ $color['l'] }}%)"
                                                    title="{{ $color['label'] }}">
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">Font / Tipografi</label>
                                        <input type="hidden" name="font_family" :value="fontFamily">
                                        <div class="space-y-2">
                                            @foreach($fonts as $key => $font)
                                                <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-rose-300 transition-colors"
                                                    :class="fontFamily === '{{ $key }}' ? 'border-rose-400 bg-rose-50' : ''">
                                                    <input type="radio" name="font_family_radio" value="{{ $key }}"
                                                        @change="fontFamily = '{{ $key }}'"
                                                        :checked="fontFamily === '{{ $key }}'"
                                                        class="w-4 h-4 text-rose-500 border-gray-300 focus:ring-rose-500">
                                                    <div>
                                                        <span class="text-sm font-medium text-gray-800" style="font-family: {{ $font['family'] }}">{{ $font['label'] }}</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">Musik Latar</label>
                                        <div class="space-y-3">
                                            <template x-if="!musicUrl">
                                                <label class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-rose-300 transition-colors duration-150 cursor-pointer block">
                                                    <template x-if="!musicUploading">
                                                        <div>
                                                            <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 0l-10.5 3m10.5-3v11.25M9 12.75v6.75a1.5 1.5 0 01-3 0v-6.75a1.5 1.5 0 013 0z" />
                                                            </svg>
                                                            <p class="text-sm text-gray-500">Klik untuk upload musik (MP3, WAV, OGG)</p>
                                                        </div>
                                                    </template>
                                                    <template x-if="musicUploading">
                                                        <p class="text-sm text-gray-500">Mengupload...</p>
                                                    </template>
                                                    <input type="file" accept="audio/*" class="hidden" @change="uploadMusic">
                                                </label>
                                            </template>
                                            <template x-if="musicUrl">
                                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                                                    <svg class="w-6 h-6 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 0l-10.5 3m10.5-3v11.25M9 12.75v6.75a1.5 1.5 0 01-3 0v-6.75a1.5 1.5 0 013 0z" />
                                                    </svg>
                                                    <audio :src="musicUrl" controls class="flex-1 h-8"></audio>
                                                    <button type="button" @click="removeMusic" class="p-1.5 bg-red-100 rounded-full hover:bg-red-200">
                                                        <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Atau URL Musik (YouTube / MP3)</label>
                                                <input type="url" name="music_url" value="{{ old('music_url', $invitation->music_url) }}"
                                                    placeholder="https://youtube.com/watch?v=..."
                                                    class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-3">Pola Background</label>
                                        <input type="hidden" name="background_pattern" :value="bgPattern">
                                        <div class="grid grid-cols-3 gap-2">
                                            @php
                                                $patterns = [
                                                    'none' => ['label' => 'Polos', 'class' => 'bg-white border border-gray-200'],
                                                    'dots' => ['label' => 'Titik', 'style' => 'background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 16px 16px;'],
                                                    'lines' => ['label' => 'Garis', 'style' => 'background: repeating-linear-gradient(0deg, transparent, transparent 20px, #f3f4f6 20px, #f3f4f6 21px);'],
                                                    'grid' => ['label' => 'Grid', 'style' => 'background-image: linear-gradient(#f3f4f6 1px, transparent 1px), linear-gradient(90deg, #f3f4f6 1px, transparent 1px); background-size: 20px 20px;'],
                                                    'crosshatch' => ['label' => 'Kotak-kotak', 'style' => 'background-image: repeating-linear-gradient(45deg, #f3f4f6 0px, #f3f4f6 2px, transparent 2px, transparent 8px), repeating-linear-gradient(-45deg, #f3f4f6 0px, #f3f4f6 2px, transparent 2px, transparent 8px);'],
                                                    'diagonal' => ['label' => 'Diagonal', 'style' => 'background: repeating-linear-gradient(45deg, transparent, transparent 10px, #f9fafb 10px, #f9fafb 11px);'],
                                                ];
                                            @endphp
                                            @foreach($patterns as $key => $pattern)
                                                <button type="button"
                                                    @click="bgPattern = '{{ $key }}'"
                                                    :class="bgPattern === '{{ $key }}' ? 'ring-rose-400 ring-2' : 'ring-transparent ring-1 ring-gray-200 hover:ring-gray-300'"
                                                    class="h-16 rounded-lg ring-offset-2 transition-all duration-150 flex items-center justify-center text-xs text-gray-500 font-medium"
                                                    style="{{ $pattern['style'] ?? '' }} background-color: white; {{ isset($pattern['class']) ? '' : '' }}"
                                                    title="{{ $pattern['label'] }}">
                                                    @if($key === 'none')
                                                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @foreach($sectionMeta as $section)
                                    @php $secConfig = config("sections.{$section['id']}"); @endphp
                                    <div x-show="activeSection === '{{ $section['id'] }}'" x-cloak>
                                        @php
                                            $animOptions = ['none', 'fade-up', 'fade-in', 'slide-left', 'slide-right', 'zoom-in', 'flip-up'];
                                        @endphp
                                        <div class="mb-4 p-3 bg-gray-50 rounded-lg space-y-3">
                                            @if($secConfig && count($secConfig['layouts']) > 1)
                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tata Letak</label>
                                                    <div class="flex gap-1.5 flex-wrap">
                                                        @foreach($secConfig['layouts'] as $layoutKey => $layout)
                                                            <button type="button"
                                                                @click="sections['{{ $section['id'] }}'].layout = '{{ $layoutKey }}'"
                                                                :class="sections['{{ $section['id'] }}'].layout === '{{ $layoutKey }}' ? 'text-white' : 'text-gray-600 bg-white border border-gray-200 hover:border-gray-300'"
                                                                class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors"
                                                                :style="sections['{{ $section['id'] }}'].layout === '{{ $layoutKey }}' ? 'background-color: hsl(var(--theme-h, 339), var(--theme-s, 90%), var(--theme-l, 50%))' : ''">
                                                                {{ $layout['label'] }}
                                                            </button>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Animasi Masuk</label>
                                                <select @change="sections['{{ $section['id'] }}'].animation = $event.target.value"
                                                    class="w-full text-sm border border-gray-200 rounded-lg px-2 py-1.5 bg-white">
                                                    @foreach($animOptions as $anim)
                                                        <option value="{{ $anim }}" {{ ($invitation->sections->where('section_key', $section['id'])->first()->animation ?? 'fade-up') === $anim ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $anim)) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @include('invitations.sections.' . $section['id'])
                                    </div>
                                @endforeach
                            </div>
                            <div x-show="preview" x-cloak class="bg-gray-100 rounded-xl p-2 flex justify-center overflow-x-auto">
                                <div class="relative w-[320px] h-[620px] bg-white rounded-[24px] shadow-lg overflow-hidden border-4 border-gray-800 shrink-0">
                                    <div class="absolute top-0 inset-x-0 h-6 bg-gray-800 flex items-center justify-center z-10">
                                        <div class="w-16 h-1.5 bg-gray-600 rounded-full"></div>
                                    </div>
                                    <iframe src="{{ route('invitations.preview', $invitation) }}"
                                            class="w-full h-full pt-6"
                                            frameborder="0"
                                            loading="lazy"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="button" @click="$dispatch('open-modal', 'template-picker')"
                                    class="flex-1 sm:inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5v-2.25A2.25 2.25 0 006.75 0h-1.5A2.25 2.25 0 003 2.25v2.25M15 4.5v-2.25A2.25 2.25 0 0012.75 0h-1.5A2.25 2.25 0 009 2.25v2.25M20.25 9v11.25A2.25 2.25 0 0118 22.5H6a2.25 2.25 0 01-2.25-2.25V9m18 0H2.25m18 0V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v3m13.5 3h.008v.008h-.008V12zm-3 0h.008v.008h-.008V12zm-3 0h.008v.008h-.008V12z" />
                                </svg>
                                Ganti Template
                            </button>
                            <button type="submit" :disabled="loading"
                                    class="flex-1 sm:inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-150">
                                <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                <span x-text="saving ? 'Menyimpan...' : 'Simpan Draft'"></span>
                            </button>
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto sm:justify-end">
                            <template x-if="!isPublished">
                                <button type="button" @click="submitPublish" :disabled="loading"
                                        class="w-full sm:inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-rose-500 hover:bg-rose-600 disabled:opacity-50 disabled:cursor-not-allowed rounded-lg transition-colors duration-150">
                                    <svg x-show="loading && !saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                    <span x-text="loading && !saving ? 'Mempublikasikan...' : 'Publikasikan'"></span>
                                </button>
                            </template>
                            <template x-if="isPublished">
                                <span class="w-full sm:inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-sm font-medium bg-emerald-50 text-emerald-700">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Published
                                </span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
         </form>
     </div>

    <x-modal name="template-picker" maxWidth="2xl">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Pilih Template</h3>
                <button type="button" @click="$dispatch('close-modal', 'template-picker')" class="p-1 text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            @include('invitations.partials.template-picker-modal')
        </div>
    </x-modal>
 </x-app-layout>

@php
    $wishQuery = \App\Models\Wish::where('invitation_id', $invitation->id)
        ->where('is_approved', true)
        ->latest();
    $initialWishes = (clone $wishQuery)->take(10)->get();
    $totalWishes = (clone $wishQuery)->count();
@endphp
<section id="wishes" class="py-16 md:py-20 px-4 md:px-6 bg-gray-50"
    x-data="{
        wishes: {{ $initialWishes->map(fn($w) => ['id' => $w->id, 'name' => $w->name, 'message' => $w->message, 'emoji' => $w->emoji, 'initial' => substr($w->name, 0, 1)])->toJson() }},
        page: 1,
        loading: false,
        hasMore: {{ $totalWishes > 10 ? 'true' : 'false' }},
        observer: null,
        init() {
            this.observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && this.hasMore && !this.loading) {
                        this.loadMore()
                    }
                })
            })
            this.$nextTick(() => {
                const sentinel = this.$el.querySelector('#wish-sentinel')
                if (sentinel) this.observer.observe(sentinel)
            })
        },
        async loadMore() {
            this.loading = true
            this.page++
            try {
                const res = await fetch('{{ route('invitations.wishes.list', $invitation->slug) }}?page=' + this.page)
                const data = await res.json()
                this.wishes = [...this.wishes, ...data.data]
                this.hasMore = data.next_page_url !== null
            } catch (e) {
                this.page--
            } finally {
                this.loading = false
            }
        }
    }">
    <div class="max-w-xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Ucapan & Doa</h2>
        <p class="text-sm text-gray-500 mb-8">Ucapan dan doa untuk kedua mempelai</p>

        <div class="space-y-3 text-left">
            <template x-for="wish in wishes" :key="wish.id">
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100"
                     x-show="true"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0">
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

        <div id="wish-sentinel" class="h-10 flex items-center justify-center">
            <template x-if="loading">
                <div class="flex items-center gap-2 text-sm text-gray-400">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Memuat...
                </div>
            </template>
            <template x-if="!hasMore && wishes.length > 0">
                <p class="text-xs text-gray-400">Semua ucapan telah ditampilkan</p>
            </template>
        </div>
    </div>
</section>

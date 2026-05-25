@if($invitation->show_countdown)
<section id="countdown" class="relative py-20 md:py-28 px-4 md:px-6 overflow-hidden"
    style="background: linear-gradient(135deg, hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) - 15%)), hsl(calc(var(--theme-h) + 30), var(--theme-s), calc(var(--theme-l) - 25%)))"
    x-data="{
        days: 0, hours: 0, minutes: 0, seconds: 0,
        target: '{{ $invitation->wedding_date ? $invitation->wedding_date->format('Y-m-d') . ($invitation->wedding_time ? 'T' . $invitation->wedding_time->format('H:i') : 'T00:00') : '' }}',
        init() {
            if (!this.target) return
            setInterval(() => {
                const now = new Date().getTime()
                const t = new Date(this.target).getTime() - now
                if (t <= 0) return
                this.days = Math.floor(t / 86400000)
                this.hours = Math.floor((t % 86400000) / 3600000)
                this.minutes = Math.floor((t % 3600000) / 60000)
                this.seconds = Math.floor((t % 60000) / 1000)
            }, 1000)
        }
    }">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-40 h-40 rounded-full bg-white blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-60 h-60 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="relative z-10 max-w-3xl mx-auto text-center text-white">
        <h2 class="text-2xl md:text-4xl font-bold mb-2">Counting Down</h2>
        <p class="text-sm opacity-70 mb-10">Menuju hari bahagia</p>
        <div class="grid grid-cols-4 gap-2 sm:gap-4 md:gap-6">
            <template x-for="(val, label) in {days: 'Hari', hours: 'Jam', minutes: 'Menit', seconds: 'Detik'}">
                <div>
                    <div class="backdrop-blur-sm bg-white/10 rounded-xl md:rounded-2xl p-2 sm:p-3 md:p-5 border border-white/20 shadow-xl">
                        <p class="text-xl sm:text-3xl md:text-5xl font-bold tracking-tight leading-tight" x-text="String(eval(label)).padStart(2, '0')"></p>
                    </div>
                    <p class="text-[10px] sm:text-xs font-medium uppercase tracking-wider mt-1 sm:mt-3 opacity-70" x-text="label"></p>
                </div>
            </template>
        </div>
    </div>
</section>
@endif

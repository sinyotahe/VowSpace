@if($invitation->show_countdown)
<section id="countdown" class="py-16 md:py-20 px-4 md:px-6 bg-white"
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
    <div class="max-w-lg mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Counting Down</h2>
        <p class="text-sm text-gray-500 mb-8">Menuju hari bahagia</p>
        <div class="grid grid-cols-4 gap-1 sm:gap-3 md:gap-6">
            <template x-for="(val, label) in {days: 'Hari', hours: 'Jam', minutes: 'Menit', seconds: 'Detik'}">
                <div class="flex flex-col items-center relative">
                    <svg class="w-full aspect-square -rotate-90" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="15.5" fill="none" stroke="#f3f4f6" stroke-width="2.5"/>
                        <circle cx="18" cy="18" r="15.5" fill="none" stroke="hsl(var(--theme-h), var(--theme-s), var(--theme-l))" stroke-width="2.5"
                            stroke-dasharray="97.4" :stroke-dashoffset="97.4 - (97.4 * eval(label) / (label === 'days' ? 365 : 24))"
                            stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-sm sm:text-xl md:text-2xl font-bold leading-tight" style="color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))" x-text="String(eval(label)).padStart(2, '0')"></span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] text-gray-500 mt-0.5 md:mt-1 uppercase tracking-wider" x-text="label"></span>
                </div>
            </template>
        </div>
    </div>
</section>
@endif

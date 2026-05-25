<section id="countdown" class="py-16 px-4 md:px-6 bg-white" x-data="{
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
        <p class="text-sm text-gray-500 mb-8">Until we say I Do</p>
        <div class="grid grid-cols-4 gap-2 sm:gap-4">
            <template x-for="(val, label) in {days: 'Hari', hours: 'Jam', minutes: 'Menit', seconds: 'Detik'}">
                <div class="flex flex-col items-center">
                    <div class="w-full aspect-square rounded-xl md:rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 10%)), hsl(var(--theme-h), var(--theme-s), var(--theme-l)))">
                        <span class="text-2xl sm:text-3xl md:text-4xl font-bold text-white leading-tight" x-text="String(eval(label)).padStart(2, '0')"></span>
                    </div>
                    <span class="text-[10px] sm:text-xs font-medium text-gray-500 mt-1 sm:mt-2 uppercase tracking-wider" x-text="label"></span>
                </div>
            </template>
        </div>
    </div>
</section>

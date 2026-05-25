<section id="footer" class="py-16 md:py-24 px-4 md:px-6 {{ $invitation->footer_bg_color ?? 'bg-gray-900' }} text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-5" style="background: radial-gradient(circle at 50% 0%, hsl(var(--theme-h), var(--theme-s), var(--theme-l)), transparent 70%);"></div>
    <div class="max-w-lg mx-auto relative z-10">
        <div class="mb-8">
            <div class="w-16 h-1 mx-auto mb-6 rounded-full" style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))"></div>
            <h2 class="text-2xl md:text-3xl font-bold text-white">Terima Kasih</h2>
            <p class="text-sm text-gray-400 mt-4 leading-relaxed max-w-md mx-auto">
                {{ $invitation->footer_text ?? 'Merupakan suatu kehormatan dan kebahagiaan apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu kepada kami.' }}
            </p>
        </div>

        <div class="flex items-center justify-center gap-4 mb-8">
            <span class="w-12 h-px bg-gray-700"></span>
            <svg class="w-5 h-5" style="color: hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 20%))" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            <span class="w-12 h-px bg-gray-700"></span>
        </div>

        <div class="space-y-1">
            <p class="text-xl md:text-2xl font-bold text-white">{{ $invitation->groom_name }}</p>
            <p class="text-sm" style="color: hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 20%))">&amp;</p>
            <p class="text-xl md:text-2xl font-bold text-white">{{ $invitation->bride_name }}</p>
        </div>

        @if($invitation->wedding_date)
            <p class="text-sm text-gray-500 mt-4">{{ $invitation->wedding_date->format('d F Y') }}</p>
        @endif

        <div class="mt-10 pt-6 border-t border-gray-800 flex flex-col md:flex-row items-center justify-center gap-4">
            <p class="text-xs text-gray-600">{{ $invitation->copyright_text ?? 'Powered by VowSpace' }}</p>
            <span class="hidden md:inline text-gray-700">·</span>
            <a href="{{ url('/') }}" class="text-xs hover:text-gray-400 transition-colors" style="color: hsl(var(--theme-h), var(--theme-s), calc(var(--theme-l) + 20%))">VowSpace</a>
        </div>
    </div>
</section>

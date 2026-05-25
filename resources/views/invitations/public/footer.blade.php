<section id="footer" class="py-16 px-4 md:px-6 {{ $invitation->footer_bg_color ?? 'bg-gray-900' }} text-center">
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl md:text-3xl font-bold text-white">Terima Kasih</h2>
            @if($invitation->footer_text)
                <p class="text-sm text-gray-400 mt-3 leading-relaxed">{{ $invitation->footer_text }}</p>
            @else
                <p class="text-sm text-gray-400 mt-3 leading-relaxed">Merupakan suatu kehormatan dan kebahagiaan apabila Bapak/Ibu/Saudara/i berkenan hadir memberikan doa restu kepada kami.</p>
            @endif
        </div>

        <div class="w-16 h-px mx-auto my-6" style="background-color: hsl(var(--theme-h), var(--theme-s), var(--theme-l))"></div>

        <div class="text-white">
            <p class="text-xl font-bold">{{ $invitation->groom_name }}</p>
            <p class="text-sm text-gray-400">&</p>
            <p class="text-xl font-bold">{{ $invitation->bride_name }}</p>
        </div>

        @if($invitation->wedding_date)
            <p class="text-sm text-gray-500 mt-4">{{ $invitation->wedding_date->format('d F Y') }}</p>
        @endif

        <div class="mt-8 pt-6 border-t border-gray-800">
            <p class="text-xs text-gray-600">{{ $invitation->copyright_text ?? 'Powered by VowSpace' }}</p>
        </div>
    </div>
</section>

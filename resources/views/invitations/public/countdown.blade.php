@if($invitation->show_countdown)
@php
    $colorMap = [
        'bg-rose-500' => ['text' => '#f43f5e', 'from' => '#fff1f2', 'border' => '#ffe4e6'],
        'bg-emerald-500' => ['text' => '#10b981', 'from' => '#ecfdf5', 'border' => '#d1fae5'],
        'bg-blue-500' => ['text' => '#3b82f6', 'from' => '#eff6ff', 'border' => '#dbeafe'],
        'bg-amber-500' => ['text' => '#f59e0b', 'from' => '#fffbeb', 'border' => '#fef3c7'],
        'bg-purple-500' => ['text' => '#a855f7', 'from' => '#faf5ff', 'border' => '#f3e8ff'],
        'bg-gray-900' => ['text' => '#111827', 'from' => '#f9fafb', 'border' => '#f3f4f6'],
    ];
    $cd = $colorMap[$invitation->countdown_color ?? 'bg-rose-500'];
@endphp
<section id="countdown" class="py-16 md:py-20 px-4 md:px-6 bg-white"
    x-data="countdownTimer"
    x-init="init()"
    data-wedding-date="{{ $invitation->wedding_date?->format('Y-m-d') }}">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">Counting Down</h2>
        <p class="text-sm text-gray-500 mb-8 md:mb-10">Menuju hari bahagia</p>

        <div class="grid grid-cols-4 gap-1 sm:gap-2 md:gap-4 max-w-xs sm:max-w-sm md:max-w-md mx-auto">
            <div class="bg-gradient-to-b rounded-lg sm:rounded-xl md:rounded-2xl p-1.5 sm:p-2 md:p-4 shadow-sm border"
                 style="background: linear-gradient(to bottom, {{ $cd['from'] }}, #ffffff); border-color: {{ $cd['border'] }};">
                <p class="text-lg sm:text-xl md:text-4xl font-bold leading-tight" style="color: {{ $cd['text'] }};" x-text="days">00</p>
                <p class="text-[9px] sm:text-[10px] md:text-xs text-gray-500 mt-0.5 md:mt-1 uppercase tracking-wider">Hari</p>
            </div>
            <div class="bg-gradient-to-b rounded-lg sm:rounded-xl md:rounded-2xl p-1.5 sm:p-2 md:p-4 shadow-sm border"
                 style="background: linear-gradient(to bottom, {{ $cd['from'] }}, #ffffff); border-color: {{ $cd['border'] }};">
                <p class="text-lg sm:text-xl md:text-4xl font-bold leading-tight" style="color: {{ $cd['text'] }};" x-text="hours">00</p>
                <p class="text-[9px] sm:text-[10px] md:text-xs text-gray-500 mt-0.5 md:mt-1 uppercase tracking-wider">Jam</p>
            </div>
            <div class="bg-gradient-to-b rounded-lg sm:rounded-xl md:rounded-2xl p-1.5 sm:p-2 md:p-4 shadow-sm border"
                 style="background: linear-gradient(to bottom, {{ $cd['from'] }}, #ffffff); border-color: {{ $cd['border'] }};">
                <p class="text-lg sm:text-xl md:text-4xl font-bold leading-tight" style="color: {{ $cd['text'] }};" x-text="minutes">00</p>
                <p class="text-[9px] sm:text-[10px] md:text-xs text-gray-500 mt-0.5 md:mt-1 uppercase tracking-wider">Menit</p>
            </div>
            <div class="bg-gradient-to-b rounded-lg sm:rounded-xl md:rounded-2xl p-1.5 sm:p-2 md:p-4 shadow-sm border"
                 style="background: linear-gradient(to bottom, {{ $cd['from'] }}, #ffffff); border-color: {{ $cd['border'] }};">
                <p class="text-lg sm:text-xl md:text-4xl font-bold leading-tight" style="color: {{ $cd['text'] }};" x-text="seconds">00</p>
                <p class="text-[9px] sm:text-[10px] md:text-xs text-gray-500 mt-0.5 md:mt-1 uppercase tracking-wider">Detik</p>
            </div>
        </div>
    </div>
</section>
@endif

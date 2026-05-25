<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('templates.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ $template->name }}</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-8">
        <!-- Preview Hero -->
        <div class="relative rounded-2xl overflow-hidden shadow-lg">
            <div class="aspect-[16/9]">
                @if($template->getPreviewUrl())
                    <img src="{{ $template->getPreviewUrl() }}" alt="{{ $template->name }}" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <div class="absolute inset-0 bg-gradient-to-br {{ $template->preview_color }}"></div>
                @endif
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end">
                <div class="p-6 sm:p-8 w-full">
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $template->name }}</h1>
                        @if($template->is_premium)
                            <span class="px-2.5 py-0.5 bg-amber-400 text-amber-900 text-xs font-semibold rounded-md">PREMIUM</span>
                        @else
                            <span class="px-2.5 py-0.5 bg-white/20 text-white text-xs font-semibold rounded-md">GRATIS</span>
                        @endif
                    </div>
                    <p class="text-sm text-white/80">Kategori: {{ $template->category }}
                        @if($template->creator)
                            &middot; oleh {{ $template->creator->name }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-center gap-3 flex-wrap">
            <a href="{{ route('templates.demo', $template) }}" target="_blank"
               class="inline-flex items-center gap-2 px-6 py-3 bg-white border-2 border-rose-500 text-rose-600 hover:bg-rose-50 text-base font-semibold rounded-xl transition-all duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Coba Demo
            </a>
            @auth
                <a href="{{ route('invitations.create', ['template_id' => $template->id]) }}"
                   class="inline-flex items-center gap-2 px-8 py-3 bg-rose-500 hover:bg-rose-600 text-white text-base font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Gunakan Template Ini
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-base font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-150">
                    Login untuk Menggunakan
                </a>
            @endauth
        </div>

        <!-- Features -->
        @if(is_array($template->features) && count($template->features))
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Fitur Template</h3>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($template->features as $feature)
                        <li class="flex items-start gap-2 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-green-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Related Templates -->
        @if($related->isNotEmpty())
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Template Terkait</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($related as $rel)
                        <div class="group bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-all duration-150 cursor-pointer">
                            <div class="aspect-[3/4] bg-gradient-to-br {{ $rel->preview_color }} relative">
                                @if($rel->is_premium)
                                    <div class="absolute top-2 right-2 px-2 py-0.5 bg-amber-400 text-amber-900 text-xs font-semibold rounded-md">PREMIUM</div>
                                @endif
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-150 flex items-center justify-center">
                                    <a href="{{ route('templates.preview', $rel) }}"
                                       class="px-3 py-1.5 bg-white text-gray-900 text-xs font-semibold rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                                        Preview
                                    </a>
                                </div>
                            </div>
                            <div class="p-3">
                                <h4 class="text-sm font-semibold text-gray-900">{{ $rel->name }}</h4>
                                @if($rel->creator)
                                    <p class="text-xs text-gray-400 mt-0.5">oleh {{ $rel->creator->name }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>

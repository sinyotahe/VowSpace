<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Template Marketplace') }}</h2>
        </div>
    </x-slot>

    @php
        $categories = $templates->pluck('category')->unique()->sort()->values();
    @endphp

    <div x-data="{
        category: '{{ request('category') }}',
        sort: '{{ request('sort', 'newest') }}',
        loading: false,
        applyFilter() {
            this.loading = true
            const params = new URLSearchParams()
            if (this.category) params.set('category', this.category)
            if (this.sort !== 'newest') params.set('sort', this.sort)
            const qs = params.toString()
            window.location.href = '{{ route('templates.index') }}' + (qs ? '?' + qs : '')
        }
    }" class="space-y-6">
        <!-- Filters -->
        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
            <div class="flex gap-2 overflow-x-auto pb-2">
                <button @click="category = ''; applyFilter()"
                        :class="!category ? 'bg-rose-500 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'"
                        class="px-4 py-2 text-sm font-medium rounded-lg whitespace-nowrap transition-colors duration-150">
                    Semua
                </button>
                @foreach($categories as $cat)
                    <button @click="category = '{{ $cat }}'; applyFilter()"
                            :class="category === '{{ $cat }}' ? 'bg-rose-500 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'"
                            class="px-4 py-2 text-sm font-medium rounded-lg whitespace-nowrap transition-colors duration-150">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
            <select x-model="sort" @change="applyFilter"
                    class="px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 bg-white">
                <option value="newest">Terbaru</option>
                <option value="popular">Terpopuler</option>
            </select>
        </div>

        <!-- Template Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach($templates as $tpl)
                <div class="group bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-all duration-150 cursor-pointer">
                    <div class="aspect-[3/4] relative">
                        @if($tpl->getThumbnailThumbUrl())
                            <img src="{{ $tpl->getThumbnailThumbUrl() }}" alt="{{ $tpl->name }}" class="absolute inset-0 w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br {{ $tpl->preview_color ?? 'from-gray-300 to-gray-500' }}"></div>
                        @endif
                        @if($tpl->is_premium)
                            <div class="absolute top-3 right-3 px-2 py-1 bg-amber-400 text-amber-900 text-xs font-semibold rounded-md">PREMIUM</div>
                        @endif
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-150 flex items-center justify-center">
                            <a href="{{ route('templates.preview', $tpl) }}"
                               class="px-4 py-2 bg-white text-gray-900 text-sm font-semibold rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                                Preview
                            </a>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-gray-900">{{ $tpl->name }}</h3>
                            <span class="text-xs text-gray-500">{{ $tpl->category }}</span>
                        </div>
                        @if($tpl->creator)
                            <p class="text-xs text-gray-400 mt-0.5">oleh {{ $tpl->creator->name }}</p>
                        @endif
                        @auth
                            <a href="{{ route('invitations.create', ['template_id' => $tpl->id]) }}"
                               class="mt-3 flex items-center justify-center w-full px-3 py-2 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                                Pilih Template
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="mt-3 flex items-center justify-center w-full px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                                Login untuk Memilih
                            </a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $templates->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
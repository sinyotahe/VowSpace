<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('guests.index', $invitation) }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Tambah Tamu') }}</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form action="{{ route('guests.store', $invitation) }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Tamu</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap"
                               class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150
                               @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror" required>
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="081234567890"
                               class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150
                               @error('phone') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                        @error('phone')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com"
                               class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150
                               @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Grup</label>
                        <select name="group"
                                class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150
                                @error('group') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                            <option value="">Pilih grup</option>
                            @foreach(['Keluarga', 'Sahabat', 'Teman Kantor', 'Tetangga'] as $g)
                                <option value="{{ $g }}" @selected(old('group') === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                        @error('group')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                        <select name="category"
                                class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150
                                @error('category') border-red-400 bg-red-50 @else border-gray-300 @enderror">
                            <option value="">Pilih kategori</option>
                            <option value="Dewasa" @selected(old('category') === 'Dewasa')>Dewasa</option>
                            <option value="Anak-anak" @selected(old('category') === 'Anak-anak')>Anak-anak</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: +1 pasangan, alergi makanan, dll"
                              class="w-full px-4 py-2.5 text-sm border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-colors duration-150
                              @error('notes') border-red-400 bg-red-50 @else border-gray-300 @enderror">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-semibold rounded-lg transition-colors duration-150">
                        Simpan Tamu
                    </button>
                    <a href="{{ route('guests.index', $invitation) }}" class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors duration-150">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('invitations.edit', $invitation) }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-150">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 leading-tight">{{ __('Galeri') }}</h2>
                    <p class="text-sm text-gray-500">{{ $invitation->groom_name }} & {{ $invitation->bride_name }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div x-data="galleryUpload('{{ route('galleries.store', $invitation) }}', '{{ csrf_token() }}')" class="space-y-6">
        <!-- Drop zone -->
        <div @drop.prevent="handleDrop($event)"
             @dragover.prevent="dragover = true"
             @dragleave.prevent="dragover = false"
             :class="dragover ? 'border-rose-400 bg-rose-50' : 'border-gray-300'"
             class="border-2 border-dashed rounded-xl p-8 text-center transition-colors duration-150 cursor-pointer"
             @click="document.getElementById('file-input').click()">

            <template x-if="!uploading">
                <div>
                    <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <p class="text-sm text-gray-500" x-text="previews.length ? previews.length + ' file dipilih, klik Upload' : 'Klik atau drag foto ke sini'"></p>
                    <p class="text-xs text-gray-400 mt-1">Foto: JPG, PNG, WebP. Maks 10MB per file</p>
                </div>
            </template>
            <template x-if="uploading">
                <p class="text-sm text-gray-500">Mengupload <span x-text="uploadProgress"></span>...</p>
            </template>
            <input id="file-input" type="file" name="files[]" multiple accept="image/*" class="hidden" @change="handleFiles($event)">
        </div>

        <!-- Preview grid before upload -->
        <template x-if="previews.length">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-medium text-gray-700"><span x-text="previews.length"></span> file dipilih</p>
                    <button @click="submitUpload" :disabled="uploading" class="px-4 py-2 text-sm font-semibold text-white bg-rose-500 hover:bg-rose-600 rounded-lg transition-colors disabled:opacity-50">
                        Upload Semua
                    </button>
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                    <template x-for="(preview, i) in previews" :key="i">
                        <div class="relative aspect-square rounded-lg overflow-hidden bg-gray-100">
                            <img :src="preview" class="w-full h-full object-cover">
                            <button @click="previews.splice(i, 1); $event.stopPropagation()" type="button" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <!-- Existing gallery -->
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
            @forelse($galleries as $gallery)
                <div class="relative group aspect-square bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg overflow-hidden">
                    @if($gallery->path && \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->path))
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->path) }}" class="w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-150 flex items-center justify-center">
                        <form action="{{ route('galleries.destroy', [$invitation, $gallery]) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 bg-red-500 text-white rounded-full">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <p class="text-sm text-gray-500">Belum ada foto. Upload foto pertama!</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>

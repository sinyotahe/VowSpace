<div class="space-y-5" x-data="{
    dragover: false,
    uploading: false,
    files: [],
    previews: [],

    handleFiles(event) {
        const selected = Array.from(event.target.files)
        selected.forEach(file => {
            this.files.push(file)
            const reader = new FileReader()
            reader.onload = (e) => this.previews.push(e.target.result)
            reader.readAsDataURL(file)
        })
    },

    handleDrop(event) {
        const dropped = Array.from(event.dataTransfer.files).filter(f => f.type.startsWith('image/'))
        dropped.forEach(file => {
            this.files.push(file)
            const reader = new FileReader()
            reader.onload = (e) => this.previews.push(e.target.result)
            reader.readAsDataURL(file)
        })
    },

    submitUpload() {
        if (!this.files.length || this.uploading) return
        this.uploading = true
        const formData = new FormData()
        this.files.forEach(file => formData.append('files[]', file))
        fetch('{{ route('galleries.store', $invitation) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(r => { if (!r.ok) throw new Error(); return r.json() })
        .then(data => {
            if (data.success) { window.location.reload() }
            else { alert(data.message || 'Upload gagal'); this.uploading = false }
        })
        .catch(() => { alert('Upload gagal'); this.uploading = false })
    },

    deletePhoto(url) {
        if (!confirm('Hapus foto ini?')) return
        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        })
        .then(r => { if (!r.ok) throw new Error(); return r.json() })
        .then(data => {
            if (data.success) { window.location.reload() }
            else { alert(data.message || 'Hapus gagal') }
        })
        .catch(() => { alert('Hapus gagal') })
    }
}">
    <div class="flex items-center gap-3 p-4 bg-sky-50 rounded-xl">
        <svg class="w-5 h-5 text-sky-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
        </svg>
        <p class="text-sm text-sky-700">Kelola foto galeri untuk undangan</p>
    </div>

    <div @drop.prevent="handleDrop($event)" @dragover.prevent="dragover = true" @dragleave.prevent="dragover = false"
         :class="dragover ? 'border-rose-400 bg-rose-50' : 'border-gray-300'"
         class="border-2 border-dashed rounded-xl p-8 text-center transition-colors duration-150 cursor-pointer"
         @click="document.getElementById('gallery-file-input').click()">
        <template x-if="!uploading">
            <div>
                <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <p class="text-sm text-gray-500" x-text="previews.length ? previews.length + ' file dipilih, klik Upload' : 'Klik atau drag foto ke sini'"></p>
                <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP. Maks 10MB per foto</p>
            </div>
        </template>
        <template x-if="uploading">
            <p class="text-sm text-gray-500">Mengupload...</p>
        </template>
        <input id="gallery-file-input" type="file" name="files[]" multiple accept="image/*" class="hidden" @change="handleFiles($event)">
    </div>

    <template x-if="previews.length">
        <div>
            <div class="flex items-center justify-between mb-3">
                <p class="text-sm font-medium text-gray-700"><span x-text="previews.length"></span> file dipilih</p>
                <button @click="submitUpload" :disabled="uploading" type="button"
                    class="px-4 py-2 text-sm font-semibold text-white bg-rose-500 hover:bg-rose-600 rounded-lg transition-colors disabled:opacity-50">
                    Upload Semua
                </button>
            </div>
            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                <template x-for="(preview, i) in previews" :key="i">
                    <div class="relative aspect-square rounded-lg overflow-hidden bg-gray-100">
                        <img :src="preview" class="w-full h-full object-cover">
                        <button @click="previews.splice(i, 1); files.splice(i, 1); $event.stopPropagation()" type="button"
                            class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
        @forelse($invitation->galleries as $gallery)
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
                    <button type="button" @click="deletePhoto('{{ str_replace("'", "\u0027", route('galleries.destroy', [$invitation, $gallery])) }}')"
                        class="p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-8 text-center">
                <p class="text-sm text-gray-400">Belum ada foto galeri</p>
            </div>
        @endforelse
    </div>
</div>

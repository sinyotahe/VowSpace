<div class="space-y-5" x-data="{
    coverUrl: '{{ str_replace("'", "\u0027", $invitation->getCoverThumbUrl()) }}',
    uploading: false,

    uploadCover(event) {
        const file = event.target.files[0]
        if (!file) return
        this.uploading = true
        const formData = new FormData()
        formData.append('file', file)
        fetch('{{ route('invitations.media.upload', [$invitation, 'cover']) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) this.coverUrl = (data.thumb || data.url) + '?t=' + Date.now()
        })
        .catch(() => { alert('Upload gagal.') })
        .finally(() => { this.uploading = false; event.target.value = '' })
    },

    removeCover() {
        if (!confirm('Hapus cover ini?')) return
        fetch('{{ route('invitations.media.delete', [$invitation, 'cover']) }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(r => r.json())
        .then(data => { if (data.success) this.coverUrl = '' })
    }
}">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Cover</label>
        <template x-if="!coverUrl">
            <label class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-rose-300 transition-colors duration-150 cursor-pointer block">
                <template x-if="!uploading">
                    <div>
                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <p class="text-sm text-gray-500">Klik atau drag foto cover di sini</p>
                        <p class="text-xs text-gray-400 mt-1">Rekomendasi: 1080x1920px, Max 5MB</p>
                    </div>
                </template>
                <template x-if="uploading">
                    <p class="text-sm text-gray-500">Mengupload...</p>
                </template>
                <input type="file" accept="image/*" class="hidden" @change="uploadCover">
            </label>
        </template>
        <template x-if="coverUrl">
            <div class="relative rounded-xl overflow-hidden group">
                <img :src="coverUrl" class="w-full h-48 object-cover rounded-xl">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-150 flex items-center justify-center gap-3">
                    <label class="p-2 bg-white/90 rounded-full cursor-pointer hover:bg-white">
                        <svg class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                        </svg>
                        <input type="file" accept="image/*" class="hidden" @change="uploadCover">
                    </label>
                    <button @click="removeCover" class="p-2 bg-red-500/90 rounded-full hover:bg-red-500">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </button>
                </div>
            </div>
        </template>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Mempelai Pria</label>
            <input type="text" name="groom_name" value="{{ old('groom_name', $invitation->groom_name) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Mempelai Wanita</label>
            <input type="text" name="bride_name" value="{{ old('bride_name', $invitation->bride_name) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ayat / Kutipan</label>
        <textarea name="quote_text" rows="2" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500" placeholder="Masukkan ayat atau kutipan yang ingin ditampilkan">{{ old('quote_text', $invitation->quote_text) }}</textarea>
    </div>
</div>

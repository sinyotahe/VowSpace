<div class="space-y-5" x-data="{
    videoUrl: '{{ str_replace("'", "\u0027", $invitation->getVideoUrl()) }}',
    uploading: false,

    uploadVideo(event) {
        const file = event.target.files[0]
        if (!file) return
        this.uploading = true
        const formData = new FormData()
        formData.append('file', file)
        fetch('{{ route('invitations.media.upload', [$invitation, 'video']) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) this.videoUrl = (data.thumb || data.url) + '?t=' + Date.now()
        })
        .catch(() => { alert('Upload gagal. Pastikan file video valid (max 50MB).') })
        .finally(() => { this.uploading = false; event.target.value = '' })
    },

    removeVideo() {
        if (!confirm('Hapus video ini?')) return
        fetch('{{ route('invitations.media.delete', [$invitation, 'video']) }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(r => r.json())
        .then(data => { if (data.success) this.videoUrl = '' })
    }
}">
    <div class="flex items-center gap-3 p-4 bg-blue-50 rounded-xl">
        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9.75a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H4.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25z" />
        </svg>
        <p class="text-sm text-blue-700">Tambahkan video momen spesial kalian</p>
    </div>

    <template x-if="!videoUrl">
        <label class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-rose-300 transition-colors duration-150 cursor-pointer block">
            <template x-if="!uploading">
                <div>
                    <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9.75a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H4.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <p class="text-sm text-gray-500">Klik untuk upload video</p>
                    <p class="text-xs text-gray-400 mt-1">MP4, WebM, MOV. Max 50MB</p>
                </div>
            </template>
            <template x-if="uploading">
                <p class="text-sm text-gray-500">Mengupload...</p>
            </template>
            <input type="file" accept="video/*" class="hidden" @change="uploadVideo">
        </label>
    </template>
    <template x-if="videoUrl">
        <div class="relative rounded-xl overflow-hidden group">
            <video :src="videoUrl" class="w-full rounded-xl" controls></video>
            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <label class="p-1.5 bg-white/90 rounded-full cursor-pointer inline-block mr-1">
                    <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                    </svg>
                    <input type="file" accept="video/*" class="hidden" @change="uploadVideo">
                </label>
                <button @click="removeVideo" class="p-1.5 bg-red-500/90 rounded-full hover:bg-red-500">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </button>
            </div>
        </div>
    </template>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">URL YouTube <span class="text-gray-400 font-normal">(untuk embed video)</span></label>
        <input type="url" name="music_url" value="{{ old('music_url', $invitation->music_url) }}" placeholder="https://youtube.com/watch?v=..." class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        <p class="text-xs text-gray-400 mt-1">Upload video di atas atau embed dari YouTube. Musik latar diatur di panel Tema.</p>
    </div>

</div>

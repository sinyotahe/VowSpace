<div class="space-y-5" x-data="{
    qrisUrl: '{{ $invitation->getQrisUrl() }}',
    uploading: false,

    uploadQris(event) {
        const file = event.target.files[0]
        if (!file) return
        this.uploading = true
        const formData = new FormData()
        formData.append('file', file)
        fetch('{{ route('invitations.media.upload', [$invitation, 'qris_image']) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(async r => {
            const data = await r.json()
            if (!r.ok) throw data
            this.qrisUrl = (data.thumb || data.url) + '?t=' + Date.now()
        })
        .catch(err => {
            alert(err?.errors?.file?.[0] || err?.error || 'Upload gagal.')
        })
        .finally(() => { this.uploading = false; event.target.value = '' })
    },

    removeQris() {
        if (!confirm('Hapus QRIS?')) return
        fetch('{{ route('invitations.media.delete', [$invitation, 'qris_image']) }}', {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(r => r.json())
        .then(data => { if (data.success) this.qrisUrl = '' })
    }
}">
    <div class="flex items-center gap-3 p-4 bg-purple-50 rounded-xl">
        <svg class="w-5 h-5 text-purple-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-sm text-purple-700">Informasi transfer untuk tamu yang ingin memberi hadiah</p>
    </div>

    <div class="p-4 bg-gray-50 rounded-xl space-y-4">
        <h4 class="text-sm font-semibold text-gray-900">Transfer Bank</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Bank</label>
                <input type="text" name="bank_name" value="{{ old('bank_name', $invitation->bank_name) }}"
                       placeholder="Bank Central Asia (BCA)"
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Rekening</label>
                <input type="text" name="bank_account" value="{{ old('bank_account', $invitation->bank_account) }}"
                       placeholder="1234567890"
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Atas Nama</label>
            <input type="text" name="bank_holder" value="{{ old('bank_holder', $invitation->bank_holder) }}"
                   placeholder="Budi Santoso"
                   class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
        </div>
    </div>

    <div class="p-4 bg-gray-50 rounded-xl space-y-4">
        <h4 class="text-sm font-semibold text-gray-900">QRIS</h4>
        <template x-if="!qrisUrl">
            <label class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-rose-300 transition-colors cursor-pointer block">
                <template x-if="!uploading">
                    <div>
                        <p class="text-sm text-gray-500">Upload gambar QRIS</p>
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG. Max 2MB</p>
                    </div>
                </template>
                <template x-if="uploading">
                    <p class="text-sm text-gray-500">Mengupload...</p>
                </template>
                <input type="file" accept="image/*" class="hidden" @change="uploadQris">
            </label>
        </template>
        <template x-if="qrisUrl">
            <div class="relative inline-block group">
                <img :src="qrisUrl" class="w-40 h-40 object-cover rounded-xl border">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex items-center justify-center gap-2">
                    <label class="p-1.5 bg-white/90 rounded-full cursor-pointer">
                        <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                        </svg>
                        <input type="file" accept="image/*" class="hidden" @change="uploadQris">
                    </label>
                    <button @click="removeQris" class="p-1.5 bg-red-500/90 rounded-full hover:bg-red-500">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>

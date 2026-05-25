<div class="space-y-5" x-data="{
    groomPhoto: '{{ str_replace("'", "\u0027", $invitation->getGroomPhotoThumbUrl()) }}',
    bridePhoto: '{{ str_replace("'", "\u0027", $invitation->getBridePhotoThumbUrl()) }}',
    uploading: null,

    uploadPhoto(event, collection) {
        const file = event.target.files[0]
        if (!file) return
        this.uploading = collection
        const formData = new FormData()
        formData.append('file', file)
        fetch('{{ route('invitations.media.upload', [$invitation, '__collection__']) }}'.replace('__collection__', collection), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const url = data.thumb || data.url
                this[collection === 'groom_photo' ? 'groomPhoto' : 'bridePhoto'] = url + '?t=' + Date.now()
            }
        })
        .catch(() => { alert('Upload gagal.') })
        .finally(() => { this.uploading = null; event.target.value = '' })
    },

    removePhoto(collection) {
        if (!confirm('Hapus foto ini?')) return
        fetch('{{ route('invitations.media.delete', [$invitation, '__collection__']) }}'.replace('__collection__', collection), {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) this[collection === 'groom_photo' ? 'groomPhoto' : 'bridePhoto'] = ''
        })
        .catch(() => { alert('Hapus gagal.') })
    }
}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <!-- Groom -->
        <div class="space-y-4 p-4 bg-gray-50 rounded-xl">
            <div class="flex items-center justify-center">
                <template x-if="!groomPhoto">
                    <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                </template>
                <template x-if="groomPhoto">
                    <img :src="groomPhoto" class="w-20 h-20 rounded-full object-cover">
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Pria</label>
                <input type="text" name="groom_name" value="{{ old('groom_name', $invitation->groom_name) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Orang Tua</label>
                <input type="text" name="groom_parents" value="{{ old('groom_parents', $invitation->groom_parents) }}"
                       placeholder="Putra dari Bpk. Agus & Ibu Sari"
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Profil</label>
                <label class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center hover:border-rose-300 transition-colors cursor-pointer block">
                    <template x-if="uploading !== 'groom_photo'">
                        <p class="text-xs text-gray-500">Klik untuk upload</p>
                    </template>
                    <template x-if="uploading === 'groom_photo'">
                        <p class="text-xs text-gray-500">Mengupload...</p>
                    </template>
                    <input type="file" accept="image/*" class="hidden" @change="uploadPhoto($event, 'groom_photo')">
                </label>
                <button x-show="groomPhoto" @click="removePhoto('groom_photo')" type="button" class="mt-2 text-xs text-red-500 hover:text-red-700">Hapus foto</button>
            </div>
        </div>
        <!-- Bride -->
        <div class="space-y-4 p-4 bg-gray-50 rounded-xl">
            <div class="flex items-center justify-center">
                <template x-if="!bridePhoto">
                    <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                </template>
                <template x-if="bridePhoto">
                    <img :src="bridePhoto" class="w-20 h-20 rounded-full object-cover">
                </template>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Wanita</label>
                <input type="text" name="bride_name" value="{{ old('bride_name', $invitation->bride_name) }}" class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Orang Tua</label>
                <input type="text" name="bride_parents" value="{{ old('bride_parents', $invitation->bride_parents) }}"
                       placeholder="Putri dari Bpk. Dedi & Ibu Rina"
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Profil</label>
                <label class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center hover:border-rose-300 transition-colors cursor-pointer block">
                    <template x-if="uploading !== 'bride_photo'">
                        <p class="text-xs text-gray-500">Klik untuk upload</p>
                    </template>
                    <template x-if="uploading === 'bride_photo'">
                        <p class="text-xs text-gray-500">Mengupload...</p>
                    </template>
                    <input type="file" accept="image/*" class="hidden" @change="uploadPhoto($event, 'bride_photo')">
                </label>
                <button x-show="bridePhoto" @click="removePhoto('bride_photo')" type="button" class="mt-2 text-xs text-red-500 hover:text-red-700">Hapus foto</button>
            </div>
        </div>
    </div>
</div>

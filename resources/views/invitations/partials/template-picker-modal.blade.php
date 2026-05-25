@php
    $tplData = \Illuminate\Support\Facades\Cache::remember('templates.active.modal', 3600, function () {
        return \App\Models\Template::where('is_active', true)->get()->map(fn($t) => [
            'id' => $t->id,
            'name' => $t->name,
            'category' => $t->category,
            'premium' => $t->is_premium,
            'color' => $t->preview_color ?? 'from-gray-300 to-gray-500',
            'thumb' => $t->getThumbnailThumbUrl(),
        ])->values()->toArray();
    });
@endphp
<div x-data="{
    templates: {{ json_encode($tplData) }},
    selected: null,
    loading: false,
    switchTemplate() {
        if (!this.selected) return
        this.loading = true
        fetch('{{ route('invitations.switch-template', $invitation) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ template_id: this.selected })
        })
        .then(async r => {
            const data = await r.json()
            if (!r.ok) throw data
            return data
        })
        .then(data => {
            window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'success', message: data.message}}))
            setTimeout(() => window.location.reload(), 1000)
        })
        .catch(err => {
            window.dispatchEvent(new CustomEvent('toast', {detail: {type: 'error', message: err.message || 'Gagal mengganti template'}}))
        })
        .finally(() => { this.loading = false })
    }
}">
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-96 overflow-y-auto p-1">
        <template x-for="tpl in templates" :key="tpl.id">
            <div @click="selected = tpl.id"
                 :class="selected === tpl.id ? 'ring-2 ring-rose-500' : 'ring-1 ring-gray-200 hover:ring-gray-300'"
                 class="rounded-xl overflow-hidden cursor-pointer transition-all duration-150 bg-white">
                <div class="aspect-[3/4] relative bg-gray-100">
                    <template x-if="tpl.thumb">
                        <img :src="tpl.thumb" :alt="tpl.name" class="absolute inset-0 w-full h-full object-cover">
                    </template>
                    <template x-if="!tpl.thumb">
                        <div class="absolute inset-0 bg-gradient-to-br" :class="tpl.color"></div>
                    </template>
                    <template x-if="tpl.premium">
                        <span class="absolute top-2 right-2 px-2 py-0.5 bg-amber-400 text-amber-900 text-xs font-semibold rounded-md">PREMIUM</span>
                    </template>
                    <div class="absolute inset-x-0 bottom-0 p-2 bg-gradient-to-t from-black/60 to-transparent">
                        <p class="text-xs font-semibold text-white" x-text="tpl.name"></p>
                        <p class="text-xs text-white/70" x-text="tpl.category"></p>
                    </div>
                </div>
            </div>
        </template>
    </div>
    <div class="mt-4 flex justify-end gap-2">
        <button type="button" @click="$dispatch('close-modal', 'template-picker')" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
            Batal
        </button>
        <button type="button" @click="switchTemplate" :disabled="!selected || loading"
                class="px-4 py-2 text-sm font-semibold text-white rounded-lg transition-colors"
                :class="selected && !loading ? 'bg-rose-500 hover:bg-rose-600' : 'bg-gray-300 cursor-not-allowed'">
            <span x-show="!loading">Ganti Template</span>
            <span x-show="loading">Mengganti...</span>
        </button>
    </div>
</div>

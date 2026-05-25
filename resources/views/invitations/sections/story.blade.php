<div x-data='{
    stories: @json($section->content["stories"] ?? [["title" => "", "date" => "", "description" => ""]], JSON_HEX_APOS),
    addStory() {
        this.stories.push({title: "", date: "", description: ""})
    },
    removeStory(i) {
        if (this.stories.length <= 1) return
        this.stories.splice(i, 1)
    }
}' class="space-y-5">
    <p class="text-sm text-gray-500">Ceritakan perjalanan cinta kalian</p>

    <template x-for="(story, i) in stories" :key="i">
        <div class="p-4 bg-gray-50 rounded-xl space-y-4">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-gray-900" x-text="'Cerita ' + (i + 1)"></h4>
                <button @click="removeStory(i)" type="button"
                        x-show="stories.length > 1"
                        class="text-xs text-red-500 hover:text-red-700">Hapus</button>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tahun / Waktu</label>
                <input type="text" x-model="story.date" :name="'stories[' + i + '][date]'"
                       placeholder="Misal: 2018"
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Cerita</label>
                <input type="text" x-model="story.title" :name="'stories[' + i + '][title]'"
                       placeholder="Misal: Pertemuan Pertama"
                       class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Cerita</label>
                <textarea x-model="story.description" :name="'stories[' + i + '][description]'"
                          rows="2" placeholder="Ceritakan momen indah kalian..."
                          class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"></textarea>
            </div>
        </div>
    </template>

    <button @click="addStory" type="button"
            class="inline-flex items-center gap-2 text-sm font-medium text-rose-600 hover:text-rose-700">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Tambah Cerita
    </button>
</div>

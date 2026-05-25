<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('designer.templates.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            <div class="min-w-0 flex-1">
                <h2 class="text-lg font-semibold text-gray-900 leading-tight truncate">Visual Builder</h2>
                <p class="text-xs text-gray-500 truncate">{{ $template->name }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('templates.preview', $template) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Preview
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $themeColors = [
            'rose' => ['h' => 339, 's' => 90, 'l' => 50, 'label' => 'Rose'],
            'pink' => ['h' => 340, 's' => 82, 'l' => 52, 'label' => 'Pink'],
            'red' => ['h' => 0, 's' => 84, 'l' => 60, 'label' => 'Red'],
            'orange' => ['h' => 24, 's' => 95, 'l' => 53, 'label' => 'Orange'],
            'amber' => ['h' => 42, 's' => 96, 'l' => 50, 'label' => 'Amber'],
            'emerald' => ['h' => 160, 's' => 84, 'l' => 39, 'label' => 'Emerald'],
            'teal' => ['h' => 180, 's' => 80, 'l' => 42, 'label' => 'Teal'],
            'cyan' => ['h' => 200, 's' => 90, 'l' => 50, 'label' => 'Cyan'],
            'blue' => ['h' => 220, 's' => 90, 'l' => 50, 'label' => 'Blue'],
            'indigo' => ['h' => 240, 's' => 80, 'l' => 55, 'label' => 'Indigo'],
            'purple' => ['h' => 280, 's' => 80, 'l' => 55, 'label' => 'Purple'],
            'violet' => ['h' => 300, 's' => 70, 'l' => 55, 'label' => 'Violet'],
        ];
        $fonts = [
            'figtree' => ['label' => 'Figtree (Modern Sans)', 'family' => "'Figtree', sans-serif"],
            'playfair-display,inter' => ['label' => 'Playfair + Inter (Luxury)', 'family' => "'Playfair Display', 'Inter', serif"],
            'cormorant-garamond,source-sans-3' => ['label' => 'Cormorant + Source Sans (Romantic)', 'family' => "'Cormorant Garamond', 'Source Sans 3', serif"],
            'lora,inter' => ['label' => 'Lora + Inter (Elegant)', 'family' => "'Lora', 'Inter', serif"],
            'poppins' => ['label' => 'Poppins (Modern)', 'family' => "'Poppins', sans-serif"],
            'dm-serif-display,dm-sans' => ['label' => 'DM Serif + DM Sans (Editorial)', 'family' => "'DM Serif Display', 'DM Sans', serif"],
        ];
        $fontGoogleUrls = [
            'figtree' => 'figtree:300,400,500,600,700',
            'playfair-display,inter' => 'playfair-display:400,500,600,700|inter:300,400,500',
            'cormorant-garamond,source-sans-3' => 'cormorant-garamond:400,500,600,700|source-sans-3:300,400,500',
            'lora,inter' => 'lora:400,500,600|inter:300,400,500',
            'poppins' => 'poppins:300,400,500,600,700',
            'dm-serif-display,dm-sans' => 'dm-serif-display:400|dm-sans:300,400,500',
        ];
        $patterns = ['none', 'dots', 'lines', 'grid', 'crosshatch', 'diagonal'];
        $animations = ['fade-up', 'fade-in', 'slide-left', 'slide-right', 'zoom-in', 'flip-up', 'none'];
    @endphp

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family={{ implode('|', array_values($fontGoogleUrls)) }}&display=swap" rel="stylesheet">

    <style>
        .bg-pattern-dots { background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 16px 16px; }
        .bg-pattern-lines { background: repeating-linear-gradient(0deg, transparent, transparent 20px, #f9fafb 20px, #f9fafb 21px); }
        .bg-pattern-grid { background-image: linear-gradient(#f3f4f6 1px, transparent 1px), linear-gradient(90deg, #f3f4f6 1px, transparent 1px); background-size: 20px 20px; }
        .bg-pattern-crosshatch { background-image: repeating-linear-gradient(45deg, #f3f4f6 0px, #f3f4f6 2px, transparent 2px, transparent 8px), repeating-linear-gradient(-45deg, #f3f4f6 0px, #f3f4f6 2px, transparent 2px, transparent 8px); }
        .bg-pattern-diagonal { background: repeating-linear-gradient(45deg, transparent, transparent 10px, #f9fafb 10px, #f9fafb 11px); }
    </style>

    <div x-data="builder()" class="-mx-4 sm:-mx-6 lg:-mx-8">
        <div class="flex h-[calc(100vh-4rem)]">
            {{-- LEFT: Palette --}}
            <div class="w-56 shrink-0 bg-gray-50 border-r border-gray-200 overflow-y-auto p-3 space-y-1 hidden lg:block">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-1">Available Sections</p>
                <template x-for="s in palette" :key="s.key">
                    <div @mousedown="addSection(s.key)"
                         draggable="false"
                         class="flex items-center gap-2 px-2.5 py-2 text-sm text-gray-600 hover:text-gray-900 hover:bg-white rounded-lg cursor-pointer transition-colors border border-transparent hover:border-gray-200">
                        <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h16.5M3.75 12h16.5m-16.5 6h16.5" /></svg>
                        <span x-text="s.label"></span>
                    </div>
                </template>
            </div>

            {{-- CENTER: Live Preview Canvas --}}
            <div class="flex-1 overflow-y-auto bg-gray-100/50 p-4 lg:p-6">
                {{-- Phone frame wrapper --}}
                <div class="max-w-md mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden"
                     :style="`--theme-h: ${currentColor.h}; --theme-s: ${currentColor.s}%; --theme-l: ${currentColor.l}%; font-family: ${currentFont.family};`"
                     :class="`bg-pattern-${bgPattern}`">
                    {{-- Canvas header --}}
                    <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span class="font-medium" x-text="sections.length + ' section' + (sections.length !== 1 ? 's' : '')"></span>
                        <button @click="openAddModal = true" class="text-rose-600 hover:text-rose-700 font-medium lg:hidden">+ Add</button>
                    </div>

                    {{-- Empty state --}}
                    <template x-if="!sections.length">
                        <div class="text-center py-16 px-4">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <p class="text-sm text-gray-400">Click a section from the palette to start building</p>
                        </div>
                    </template>

                    {{-- Section list --}}
                    <template x-for="(sec, i) in sections" :key="sec.key">
                        <div class="relative group">
                            {{-- Drag handle bar --}}
                            <div class="flex items-center gap-2 px-3 py-1.5 bg-gray-50/90 backdrop-blur-sm border-b border-gray-100 cursor-grab transition-colors"
                                 :class="{ 'bg-rose-50/90 border-rose-200': selected === i }"
                                 draggable="true"
                                 @dragstart="dragStart(i, $event)"
                                 @dragover.prevent="dragOver = i"
                                 @dragleave="dragOver = null"
                                 @drop.prevent="dropSection(i, $event)"
                                 @dragend="dragOver = null">
                                <svg class="w-3.5 h-3.5 text-gray-400 shrink-0 cursor-grab" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg>
                                <span class="text-[11px] font-medium text-gray-500 uppercase tracking-wider truncate" x-text="getLabel(sec.key)"></span>
                                <span class="text-[10px] text-gray-400 ml-auto hidden sm:inline" x-text="sec.layout"></span>
                                <button @click.stop="removeSection(i)" class="p-0.5 text-gray-400 hover:text-red-500 rounded transition-colors opacity-0 group-hover:opacity-100">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>

                            {{-- Section content --}}
                            <div @click="select(i)"
                                 class="cursor-pointer transition-all duration-150"
                                 :class="{ 'opacity-60': dragOver === i }">
                                <div :class="selected === i ? 'ring-2 ring-rose-400 ring-inset' : ''">
                                    <div class="[&_a]:pointer-events-none [&_button]:pointer-events-none [&_input]:pointer-events-none [&_textarea]:pointer-events-none [&_select]:pointer-events-none select-none"
                                         x-html="sectionHtml[sec.key]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Add section button --}}
                    <template x-if="sections.length > 0">
                        <div class="text-center py-3 border-t border-gray-100">
                            <button @click="openAddModal = true"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                Add Section
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Canvas footer hint --}}
                <p class="text-center text-[10px] text-gray-400 mt-3 hidden lg:block">Click a section in the preview to configure it</p>
            </div>

            {{-- RIGHT: Settings Panel --}}
            <div class="w-72 shrink-0 bg-white border-l border-gray-200 overflow-y-auto p-4 space-y-5 hidden lg:block">
                {{-- Section Settings --}}
                <template x-if="selectedSection">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                            <span class="w-5 h-5 rounded bg-rose-100 text-rose-600 flex items-center justify-center text-xs font-bold" x-text="(selected ?? 0) + 1"></span>
                            <span x-text="getLabel(selectedSection.key)"></span>
                        </h3>

                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Layout</label>
                            <select x-model="selectedSection.layout" @change="changeLayout(selected)"
                                    class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                <template x-for="l in getLayouts(selectedSection.key)" :key="l">
                                    <option :value="l" x-text="l.charAt(0).toUpperCase() + l.slice(1).replace('-', ' ')"></option>
                                </template>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Animation</label>
                            <select x-model="selectedSection.animation" @change="save()"
                                    class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                <template x-for="a in animations" :key="a">
                                    <option :value="a" x-text="a.charAt(0).toUpperCase() + a.slice(1)"></option>
                                </template>
                            </select>
                        </div>

                        <button @click="removeSection(selected)"
                                class="w-full py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">
                            Remove This Section
                        </button>
                    </div>
                </template>

                {{-- Theme Settings --}}
                <template x-if="!selectedSection">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Theme Settings</h3>

                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 mb-2">Theme Color</label>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="(c, key) in themeColors" :key="key">
                                    <button @click="themeColor = key; saveTheme()"
                                            :style="`background-color: hsl(${c.h}, ${c.s}%, ${c.l}%)`"
                                            :class="themeColor === key ? 'ring-2 ring-offset-2 ring-gray-400 scale-110' : ''"
                                            class="w-7 h-7 rounded-full transition-all duration-150 border border-white/50">
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Font</label>
                            <select x-model="fontFamily" @change="saveTheme()"
                                    class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                <template x-for="(f, key) in fontOptions" :key="key">
                                    <option :value="key" x-text="f.label"></option>
                                </template>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Background Pattern</label>
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="p in patterns" :key="p">
                                    <button @click="bgPattern = p; saveTheme()"
                                            :class="bgPattern === p ? 'ring-2 ring-rose-400' : ''"
                                            class="h-10 rounded-lg border border-gray-200 bg-white overflow-hidden transition-all"
                                            :style="p === 'dots' ? 'background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 8px 8px;' : ''">
                                        <span class="text-[10px] text-gray-400 font-medium" x-text="p === 'none' ? 'None' : ''"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Add Section Modal --}}
        <div x-show="openAddModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             @click.self="openAddModal = false">
            <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md max-h-[70vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-900">Add a Section</h3>
                    <button @click="openAddModal = false" class="p-1 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="space-y-1">
                    <template x-for="s in palette" :key="s.key">
                        <template x-if="!sections.some(s2 => s2.key === s.key)">
                            <button @click="addSection(s.key); openAddModal = false"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-left text-gray-700 hover:bg-rose-50 hover:text-rose-700 rounded-lg transition-colors">
                                <span class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500" x-text="s.label.charAt(0)"></span>
                                <div>
                                    <p class="font-medium" x-text="s.label"></p>
                                    <p class="text-xs text-gray-400" x-text="Object.keys(s.layouts).length + ' layouts available'"></p>
                                </div>
                            </button>
                        </template>
                    </template>
                    <template x-if="palette.every(s => sections.some(s2 => s2.key === s.key))">
                        <p class="text-sm text-gray-400 text-center py-6">All sections have been added</p>
                    </template>
                </div>
            </div>
        </div>

        {{-- Toast --}}
        <div x-show="toast" x-transition.duration.200
             class="fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white"
             :class="toastType === 'error' ? 'bg-red-500' : 'bg-emerald-500'"
             x-text="toast" @click="toast = null">
        </div>
    </div>

    @push('scripts')
    <script>
    function builder() {
        return {
            sections: @js($sectionConfigs),
            sectionHtml: @js($sectionHtmls),
            palette: @js($palette),
            selected: null,
            dragOver: null,
            openAddModal: false,
            toast: null,
            toastType: 'success',
            saving: false,
            themeColor: '{{ $template->theme_config['theme_color'] ?? 'rose' }}',
            fontFamily: '{{ $template->theme_config['font_family'] ?? 'figtree' }}',
            bgPattern: '{{ $template->theme_config['suggested_pattern'] ?? 'none' }}',
            themeColors: @js($themeColors),
            fontOptions: @js($fonts),
            patterns: @js($patterns),
            animations: @js($animations),

            get currentColor() {
                const c = this.themeColors[this.themeColor]
                return c || this.themeColors['rose']
            },

            get currentFont() {
                const f = this.fontOptions[this.fontFamily]
                return f || this.fontOptions['figtree']
            },

            get selectedSection() {
                if (this.selected === null || !this.sections[this.selected]) return null
                return this.sections[this.selected]
            },

            getLabel(key) {
                const s = this.palette.find(p => p.key === key)
                return s ? s.label : key.charAt(0).toUpperCase() + key.slice(1)
            },

            getLayouts(key) {
                const s = this.palette.find(p => p.key === key)
                return s ? Object.keys(s.layouts) : ['default']
            },

            select(i) {
                this.selected = this.selected === i ? null : i
            },

            addSection(key) {
                const s = this.palette.find(p => p.key === key)
                if (!s || this.sections.some(s2 => s2.key === key)) return
                this.sections.push({
                    key: key,
                    layout: s.default_layout,
                    animation: 'fade-up',
                })
                this.selected = this.sections.length - 1
                this.fetchAndRender(key, s.default_layout, 'fade-up')
                this.save()
            },

            removeSection(i) {
                const key = this.sections[i].key
                this.sections.splice(i, 1)
                delete this.sectionHtml[key]
                if (this.selected === i) this.selected = null
                else if (this.selected > i) this.selected--
                this.save()
            },

            changeLayout(i) {
                const sec = this.sections[i]
                if (!sec) return
                this.fetchAndRender(sec.key, sec.layout, sec.animation)
                this.save()
            },

            fetchAndRender(key, layout, animation) {
                fetch('{{ route('designer.templates.render-section', $template) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ section_key: key, layout: layout, animation: animation }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.html) {
                        this.sectionHtml[key] = data.html
                    }
                })
                .catch(() => this.showToast('Render failed', 'error'))
            },

            dragStart(i, ev) {
                ev.dataTransfer.effectAllowed = 'move'
                ev.dataTransfer.setData('text/plain', i)
            },

            dropSection(i, ev) {
                const from = parseInt(ev.dataTransfer.getData('text/plain'))
                if (isNaN(from) || from === i) return
                const [item] = this.sections.splice(from, 1)
                this.sections.splice(i, 0, item)
                this.selected = i
                this.dragOver = null
                this.save()
            },

            save() {
                if (this.saving) return
                this.saving = true
                fetch('{{ route('designer.templates.save-sections', $template) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        sections: this.sections.map(s => ({
                            key: s.key,
                            layout: s.layout,
                            animation: s.animation,
                        })),
                    }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) this.showToast('Saved!')
                })
                .catch(() => this.showToast('Save failed', 'error'))
                .finally(() => { this.saving = false })
            },

            saveTheme() {
                fetch('{{ route('designer.templates.save-theme', $template) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        theme_color: this.themeColor,
                        font_family: this.fontFamily,
                        suggested_pattern: this.bgPattern,
                    }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) this.showToast('Theme saved!')
                })
                .catch(() => this.showToast('Save failed', 'error'))
            },

            showToast(msg, type) {
                this.toast = msg
                this.toastType = type || 'success'
                setTimeout(() => { this.toast = null }, 2000)
            },
        }
    }
    </script>
    @endpush
</x-app-layout>

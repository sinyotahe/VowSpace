<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('designer.templates.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            <div class="min-w-0 flex-1">
                <h2 class="text-lg font-semibold text-gray-900 leading-tight">Visual Template Creator</h2>
                <p class="text-xs text-gray-500">Atur layout dan tema template undangan</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" form="template-form" :disabled="saving"
                        class="px-5 py-2 bg-rose-500 hover:bg-rose-600 disabled:bg-rose-300 text-white text-sm font-semibold rounded-lg transition-colors duration-150 flex items-center gap-2">
                    <svg x-show="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    <span x-text="saving ? 'Menyimpan...' : 'Simpan Template'"></span>
                </button>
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
        $colorGradients = [
            'rose' => 'from-rose-400 to-pink-600',
            'pink' => 'from-pink-400 to-rose-600',
            'red' => 'from-red-400 to-rose-600',
            'orange' => 'from-orange-400 to-red-500',
            'amber' => 'from-amber-400 to-orange-500',
            'emerald' => 'from-emerald-400 to-teal-600',
            'teal' => 'from-teal-400 to-cyan-600',
            'cyan' => 'from-cyan-400 to-blue-500',
            'blue' => 'from-blue-400 to-indigo-600',
            'indigo' => 'from-indigo-400 to-purple-600',
            'purple' => 'from-purple-400 to-violet-600',
            'violet' => 'from-violet-400 to-purple-600',
        ];
        $fonts = [
            'figtree' => ['label' => 'Figtree (Modern Sans)', 'family' => "'Figtree', sans-serif"],
            'playfair-display,inter' => ['label' => 'Playfair + Inter (Luxury)', 'family' => "'Playfair Display', 'Inter', serif"],
            'cormorant-garamond,source-sans-3' => ['label' => 'Cormorant + Source Sans (Romantic)', 'family' => "'Cormorant Garamond', 'Source Sans 3', serif"],
            'lora,inter' => ['label' => 'Lora + Inter (Elegant)', 'family' => "'Lora', 'Inter', serif"],
            'poppins' => ['label' => 'Poppins (Modern)', 'family' => "'Poppins', sans-serif"],
            'dm-serif-display,dm-sans' => ['label' => 'DM Serif + DM Sans (Editorial)', 'family' => "'DM Serif Display', 'DM Sans', serif"],
        ];
        $patterns = ['none', 'dots', 'lines', 'grid', 'crosshatch', 'diagonal'];
        $animations = ['fade-up', 'fade-in', 'slide-left', 'slide-right', 'zoom-in', 'flip-up', 'none'];

        $sectionIcons = [
            'hero' => '🏠', 'couple' => '💑', 'event' => '📅', 'countdown' => '⏱',
            'story' => '📖', 'gallery' => '🖼', 'video' => '🎥', 'rsvp' => '💌',
            'wishes' => '💬', 'gift' => '🎁', 'maps' => '📍', 'footer' => '📄',
        ];

        $allSections = config('sections', []);
        $categoryDefaults = [
            'elegant' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
            'modern' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
            'floral' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
            'minimalist' => ['hero', 'couple', 'event', 'gallery', 'rsvp', 'wishes', 'footer'],
            'luxury' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
            'islamic' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
            'traditional' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        ];
    @endphp

    <form id="template-form" action="{{ route('designer.templates.store') }}" method="POST" enctype="multipart/form-data"
          @submit="
              previewColorEl = document.getElementById('preview_color_input');
              if (previewColorEl) previewColorEl.value = colorGradients[themeColor] || 'from-rose-400 to-pink-600';
              themeConfigEl = document.getElementById('theme_config_input');
              if (themeConfigEl) themeConfigEl.value = JSON.stringify({
                  theme_color: themeColor,
                  font_family: fontFamily,
                  suggested_pattern: bgPattern,
                  supported_sections: sections.map(function(s) { return {key: s.key, layout: s.layout, animation: s.animation}; })
              });
              saving = true;
          ">
        @csrf
        <input type="hidden" name="theme_config" id="theme_config_input" value="">
        <input type="hidden" name="preview_color" id="preview_color_input" value="from-rose-400 to-pink-600">

        <div x-data="templateCreator()" class="-mx-4 sm:-mx-6 lg:-mx-8">
            <div class="flex h-[calc(100vh-4rem)]">
                {{-- LEFT: Controls Panel --}}
                <div class="w-80 shrink-0 bg-gray-50 border-r border-gray-200 overflow-y-auto p-4 space-y-5 hidden lg:block">
                    {{-- Template Info Section --}}
                    <div class="space-y-3">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Template Info</p>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Nama Template</label>
                            <input type="text" name="name" x-model="templateName" required
                                   class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400"
                                   placeholder="Masukkan nama template">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                            <select name="category" x-model="category" @change="onCategoryChange()" required
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                <option value="">Pilih kategori</option>
                                @foreach(['Elegant', 'Modern', 'Floral', 'Minimalist', 'Luxury', 'Islamic', 'Traditional'] as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Thumbnail</label>
                            <div class="flex items-center gap-3">
                                <label class="flex-1 cursor-pointer">
                                    <div class="border-2 border-dashed border-gray-300 hover:border-rose-400 rounded-lg p-3 text-center transition-colors"
                                         :class="thumbnailPreview ? 'border-rose-300 bg-rose-50/30' : ''">
                                        <template x-if="!thumbnailPreview">
                                            <div>
                                                <svg class="w-6 h-6 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                                                <p class="text-[10px] text-gray-400 mt-1">Upload</p>
                                            </div>
                                        </template>
                                        <template x-if="thumbnailPreview">
                                            <img :src="thumbnailPreview" class="max-h-16 mx-auto rounded">
                                        </template>
                                    </div>
                                    <input type="file" name="thumbnail" accept="image/*" class="hidden" @change="previewThumbnail($event)">
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="is_premium" id="is_premium" value="1" x-model="isPremium"
                                   class="rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                            <label for="is_premium" class="text-sm font-medium text-gray-700">Template Premium</label>
                        </div>

                        <div x-show="isPremium" class="space-y-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Harga (Rp)</label>
                                <input type="number" name="price" min="0" step="1000"
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="revenue_sharing_enabled" id="revenue_sharing_enabled" value="1"
                                       class="rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                                <label for="revenue_sharing_enabled" class="text-sm text-gray-600">Revenue Sharing</label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Fitur</label>
                            <textarea name="features" rows="2" placeholder='["Modern","Responsive","Customizable"]'
                                      class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400 font-mono"></textarea>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    {{-- Theme Settings --}}
                    <div class="space-y-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Theme</p>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-2">Warna Tema</label>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($themeColors as $key => $c)
                                    <button type="button" @click="themeColor = '{{ $key }}'"
                                            :class="themeColor === '{{ $key }}' ? 'ring-2 ring-offset-2 ring-gray-400 scale-110' : ''"
                                            style="background-color: hsl({{ $c['h'] }}, {{ $c['s'] }}%, {{ $c['l'] }}%)"
                                            class="w-7 h-7 rounded-full transition-all duration-150 border border-white/50"
                                            title="{{ $c['label'] }}">
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Font</label>
                            <select x-model="fontFamily"
                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                @foreach($fonts as $key => $f)
                                    <option value="{{ $key }}">{{ $f['label'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Background Pattern</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach($patterns as $p)
                                    <button type="button" @click="bgPattern = '{{ $p }}'"
                                            :class="bgPattern === '{{ $p }}' ? 'ring-2 ring-rose-400' : ''"
                                            class="h-10 rounded-lg border border-gray-200 bg-white overflow-hidden transition-all"
                                            style="{{ $p === 'dots' ? 'background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 8px 8px;' : '' }}">
                                        <span class="text-[10px] text-gray-400 font-medium">{{ $p === 'none' ? 'None' : '' }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    {{-- Section Settings (when selected) / Palette (when not) --}}
                    <template x-if="selectedSection">
                        <div class="space-y-3">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span x-text="getLabel(selectedSection.key)"></span>
                            </p>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Layout</label>
                                <select x-model="selectedSection.layout"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    <template x-for="l in getLayouts(selectedSection.key)" :key="l">
                                        <option :value="l" x-text="l.charAt(0).toUpperCase() + l.slice(1).replace('-', ' ')"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Animation</label>
                                <select x-model="selectedSection.animation"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    @foreach($animations as $a)
                                        <option value="{{ $a }}">{{ ucfirst(str_replace('-', ' ', $a)) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="button" @click="removeSection(selected)"
                                    class="w-full py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                Hapus Section
                            </button>
                        </div>
                    </template>

                    <template x-if="!selectedSection">
                        <div class="space-y-2">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tambah Section</p>
                            <p class="text-[11px] text-gray-400 leading-relaxed">Klik section untuk menambahkan ke canvas, lalu urutkan dengan drag & drop.</p>
                            <div class="grid grid-cols-2 gap-1.5">
                                <template x-for="s in availablePalette" :key="s.key">
                                    <button type="button" @click="addSection(s.key)"
                                            class="flex items-center gap-2 px-2.5 py-2 text-xs text-left text-gray-600 hover:text-gray-900 hover:bg-white rounded-lg transition-colors border border-transparent hover:border-gray-200">
                                        <span x-text="sectionIcons[s.key] || '📦'" class="text-sm"></span>
                                        <span x-text="s.label"></span>
                                    </button>
                                </template>
                            </div>
                            <template x-if="availablePalette.length === 0">
                                <p class="text-xs text-gray-400 text-center py-3">Semua section sudah ditambahkan</p>
                            </template>
                        </div>
                    </template>
                </div>

                {{-- CENTER: Canvas --}}
                <div class="flex-1 overflow-y-auto bg-gray-100/50 p-4 lg:p-6">
                    {{-- Canvas Preview Header --}}
                    <div class="max-w-lg mx-auto mb-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6h16.5M3.75 12h16.5m-16.5 6h16.5" /></svg>
                            <span class="text-xs font-medium text-gray-400">Canvas <span class="text-gray-300">·</span> <span x-text="sections.length + ' section' + (sections.length !== 1 ? 's' : '')"></span></span>
                        </div>
                        <button type="button" @click="openAddModal = true"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors lg:hidden">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                            Add
                        </button>
                    </div>

                    {{-- Empty State --}}
                    <template x-if="!sections.length">
                        <div class="max-w-lg mx-auto text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <p class="text-sm text-gray-400 mb-1">Belum ada section</p>
                            <p class="text-xs text-gray-400">Pilih kategori dulu, atau klik section di panel kiri untuk memulai</p>
                        </div>
                    </template>

                    {{-- Canvas Sections --}}
                    <div class="max-w-lg mx-auto space-y-3">
                        <template x-for="(sec, i) in sections" :key="sec.key + '-' + i">
                            <div @click="select(i)"
                                 :class="selected === i ? 'ring-2 ring-rose-400 shadow-md' : 'shadow-sm hover:shadow'"
                                 class="bg-white rounded-xl border border-gray-200 overflow-hidden cursor-pointer transition-all">
                                {{-- Section Header (drag handle) --}}
                                <div class="flex items-center gap-2 px-3 py-2.5 border-b border-gray-100 bg-gray-50/50"
                                     draggable="true"
                                     @dragstart="dragStart(i, $event)"
                                     @dragover.prevent="dragOver = i"
                                     @dragleave="dragOver = null"
                                     @drop.prevent="dropSection(i, $event)"
                                     @dragend="dragOver = null">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0 cursor-grab" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg>
                                    <span class="text-sm" x-text="sectionIcons[sec.key] || '📦'"></span>
                                    <span class="text-sm font-medium text-gray-700 truncate flex-1" x-text="getLabel(sec.key)"></span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-1.5 py-0.5 bg-gray-100 rounded text-[10px] font-medium text-gray-500" x-text="sec.layout"></span>
                                        <span class="px-1.5 py-0.5 bg-gray-100 rounded text-[10px] font-medium text-gray-500 hidden sm:inline" x-text="sec.animation"></span>
                                    </div>
                                    <button type="button" @click.stop="removeSection(i)" class="p-1 text-gray-400 hover:text-red-500 rounded transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                                {{-- Section Body Preview --}}
                                <div class="px-3 py-3 flex items-center gap-3" :class="{ 'opacity-50': dragOver === i }">
                                    <div class="flex-1">
                                        <div class="h-2 w-3/4 rounded bg-gray-100 mb-1.5"></div>
                                        <div class="h-2 w-1/2 rounded bg-gray-50"></div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs text-gray-300">#<span x-text="i + 1"></span></span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Drop Zone Hint --}}
                        <template x-if="sections.length > 0">
                            <div class="text-center pt-1">
                                <button type="button" @click="openAddModal = true"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    Tambah Section
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Add Section Modal (mobile) --}}
            <div x-show="openAddModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4"
                 @click.self="openAddModal = false">
                <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md max-h-[70vh] overflow-y-auto">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-semibold text-gray-900">Tambah Section</h3>
                        <button type="button" @click="openAddModal = false" class="p-1 text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <div class="space-y-1">
                        <template x-for="s in availablePalette" :key="s.key">
                            <button type="button" @click="addSection(s.key); openAddModal = false"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-left text-gray-700 hover:bg-rose-50 hover:text-rose-700 rounded-lg transition-colors">
                                <span class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-base" x-text="sectionIcons[s.key] || '📦'"></span>
                                <div>
                                    <p class="font-medium" x-text="s.label"></p>
                                    <p class="text-xs text-gray-400" x-text="Object.keys(s.layouts).length + ' layout'"></p>
                                </div>
                            </button>
                        </template>
                        <template x-if="availablePalette.length === 0">
                            <p class="text-sm text-gray-400 text-center py-6">Semua section sudah ditambahkan</p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Toast Notification --}}
            <div x-show="toast" x-transition.duration.200
                 class="fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-medium"
                 :class="toastType === 'error' ? 'bg-red-500 text-white' : 'bg-emerald-500 text-white'"
                 x-text="toast" @click="toast = null">
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
    function templateCreator() {
        return {
            templateName: '',
            category: 'Elegant',
            sections: [],
            selected: null,
            dragOver: null,
            openAddModal: false,
            saving: false,
            toast: null,
            toastType: 'success',
            isPremium: false,
            thumbnailPreview: null,

            themeColor: 'rose',
            fontFamily: 'figtree',
            bgPattern: 'none',

            palette: @js(array_values(array_map(fn($k, $v) => [
                'key' => $k,
                'label' => $v['label'],
                'layouts' => array_map(fn($l) => $l['label'], $v['layouts']),
                'default_layout' => $v['default_layout'] ?? 'default',
            ], array_keys($allSections), $allSections))),

            animations: @js($animations),
            sectionIcons: @js($sectionIcons),
            colorGradients: @js($colorGradients),

            categoryDefaults: @js($categoryDefaults),

            init() {
                this.onCategoryChange()
            },

            get availablePalette() {
                return this.palette.filter(function(s) {
                    return !this.sections.some(function(s2) { return s2.key === s.key })
                }.bind(this))
            },

            get selectedSection() {
                if (this.selected === null || !this.sections[this.selected]) return null
                return this.sections[this.selected]
            },

            getLabel(key) {
                var s = this.palette.find(function(p) { return p.key === key })
                return s ? s.label : key.charAt(0).toUpperCase() + key.slice(1)
            },

            getLayouts(key) {
                var s = this.palette.find(function(p) { return p.key === key })
                return s ? Object.keys(s.layouts) : ['default']
            },

            onCategoryChange() {
                var catKey = this.category ? this.category.toLowerCase() : 'elegant'
                var defaultKeys = this.categoryDefaults[catKey] || this.categoryDefaults['elegant']
                var self = this
                this.sections = []
                this.selected = null
                defaultKeys.forEach(function(key) {
                    var cfg = self.palette.find(function(p) { return p.key === key })
                    if (cfg) {
                        self.sections.push({
                            key: key,
                            layout: cfg.default_layout,
                            animation: 'fade-up',
                        })
                    }
                })
            },

            select(i) {
                this.selected = this.selected === i ? null : i
            },

            addSection(key) {
                var s = this.palette.find(function(p) { return p.key === key })
                if (!s || this.sections.some(function(s2) { return s2.key === key })) return
                this.sections.push({
                    key: key,
                    layout: s.default_layout,
                    animation: 'fade-up',
                })
                this.selected = this.sections.length - 1
            },

            removeSection(i) {
                this.sections.splice(i, 1)
                if (this.selected === i) this.selected = null
                else if (this.selected > i) this.selected--
            },

            dragStart(i, ev) {
                ev.dataTransfer.effectAllowed = 'move'
                ev.dataTransfer.setData('text/plain', i)
            },

            dropSection(i, ev) {
                var from = parseInt(ev.dataTransfer.getData('text/plain'))
                if (isNaN(from) || from === i) return
                var item = this.sections.splice(from, 1)[0]
                this.sections.splice(i, 0, item)
                this.selected = i
                this.dragOver = null
            },

            previewThumbnail(ev) {
                var file = ev.target.files[0]
                if (file) {
                    var reader = new FileReader()
                    var self = this
                    reader.onload = function(e) {
                        self.thumbnailPreview = e.target.result
                    }
                    reader.readAsDataURL(file)
                }
            },

            showToast(msg, type) {
                this.toast = msg
                this.toastType = type || 'success'
                setTimeout(function() { this.toast = null }.bind(this), 2500)
            },
        }
    }
    </script>
    @endpush
</x-app-layout>

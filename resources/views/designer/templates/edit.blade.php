<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('designer.templates.index') }}" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </a>
            <div class="min-w-0 flex-1">
                <h2 class="text-lg font-semibold text-gray-900 leading-tight truncate">Edit: {{ $template->name }}</h2>
                <p class="text-xs text-gray-500">
                    Status:
                    @if($template->status === 'approved')
                        <span class="text-green-600 font-medium">Approved</span>
                    @elseif($template->status === 'pending')
                        <span class="text-amber-600 font-medium">Pending</span>
                    @elseif($template->status === 'rejected')
                        <span class="text-red-600 font-medium">Rejected</span>
                    @else
                        <span class="text-gray-600 font-medium">Draft</span>
                    @endif
                    @if($template->version) · v{{ $template->version }} @endif
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('templates.preview', $template) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Preview
                </a>
                <button type="submit" form="template-form"
                        class="px-5 py-2 bg-rose-500 hover:bg-rose-600 disabled:bg-rose-300 text-white text-sm font-semibold rounded-lg transition-colors duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    Simpan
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
        $da = $template->design_assets ?? [];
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

    {{-- Success message --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="text-green-500 hover:text-green-700">&times;</button>
        </div>
    @endif

    <form id="template-form" action="{{ route('designer.templates.update', $template) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div x-data="editor()" class="-mx-4 sm:-mx-6 lg:-mx-8">
            <div class="flex h-[calc(100vh-4rem)]">
                {{-- LEFT: Metadata + Settings Panel --}}
                <div class="w-80 shrink-0 bg-gray-50 border-r border-gray-200 overflow-y-auto p-4 space-y-4 hidden lg:block text-sm">
                    {{-- === INFO === --}}
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Info Template</p>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Nama Template</label>
                                <input type="text" name="name" value="{{ old('name', $template->name) }}" required
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                                <select name="category" required
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    @foreach(['Elegant','Modern','Floral','Minimalist','Luxury','Islamic','Traditional'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $template->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                @error('category') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Thumbnail</label>
                                <div class="flex items-center gap-3">
                                    <label class="flex-1 cursor-pointer">
                                        <div class="border-2 border-dashed border-gray-300 hover:border-rose-400 rounded-lg p-2 text-center transition-colors"
                                             :class="thumbnailPreview ? 'border-rose-300 bg-rose-50/30' : ''">
                                            <template x-if="!thumbnailPreview">
                                                <svg class="w-6 h-6 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                                            </template>
                                            <template x-if="thumbnailPreview">
                                                <img :src="thumbnailPreview" class="max-h-12 mx-auto rounded">
                                            </template>
                                            <template x-if="!thumbnailPreview && existingThumbnail">
                                                <img src="{{ $template->getThumbnailThumbUrl() }}" class="max-h-12 mx-auto rounded">
                                            </template>
                                        </div>
                                        <input type="file" name="thumbnail" accept="image/*" class="hidden" @change="previewThumbnail($event)">
                                    </label>
                                </div>
                                @error('thumbnail') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Fitur (JSON array)</label>
                                <textarea name="features" rows="2" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400 font-mono">{{ old('features', is_string($template->features) ? $template->features : json_encode($template->features ?? [])) }}</textarea>
                                @error('features') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    {{-- === THEME (collapsible) === --}}
                    <div x-data="{ open: true }">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 w-full text-left">
                            <svg :class="open ? 'rotate-90' : ''" class="w-3 h-3 text-gray-400 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Theme</span>
                        </button>
                        <div x-show="open" x-collapse class="pt-3 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-2">Warna Tema</label>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($themeColors as $key => $c)
                                        <button type="button" @click="themeColor = '{{ $key }}'; saveTheme()"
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
                                <select x-model="fontFamily" @change="saveTheme()" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    @foreach($fonts as $key => $f)
                                        <option value="{{ $key }}">{{ $f['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Background Pattern</label>
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach($patterns as $p)
                                        <button type="button" @click="bgPattern = '{{ $p }}'; saveTheme()"
                                                :class="bgPattern === '{{ $p }}' ? 'ring-2 ring-rose-400' : ''"
                                                class="h-10 rounded-lg border border-gray-200 bg-white overflow-hidden transition-all"
                                                style="{{ $p === 'dots' ? 'background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 8px 8px;' : '' }}">
                                            <span class="text-[10px] text-gray-400 font-medium">{{ $p === 'none' ? 'None' : '' }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    {{-- === SECTION SETTINGS or PALETTE === --}}
                    <template x-if="selectedSection">
                        <div class="space-y-3">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span x-text="getLabel(selectedSection.key)"></span>
                            </p>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Layout</label>
                                <select x-model="selectedSection.layout" @change="changeLayout(selected)" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    <template x-for="l in getLayouts(selectedSection.key)" :key="l">
                                        <option :value="l" x-text="l.charAt(0).toUpperCase() + l.slice(1).replace('-', ' ')"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Animation</label>
                                <select x-model="selectedSection.animation" @change="save()" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    @foreach($animations as $a)
                                        <option value="{{ $a }}">{{ ucfirst(str_replace('-', ' ', $a)) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="button" @click="removeSection(selected)" class="w-full py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                Hapus Section
                            </button>
                        </div>
                    </template>

                    <template x-if="!selectedSection">
                        <div class="space-y-2">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tambah Section</p>
                            <p class="text-[11px] text-gray-400 leading-relaxed">Klik section untuk menambah ke canvas, lalu urutkan dengan drag & drop.</p>
                            <div class="grid grid-cols-2 gap-1.5">
                                <template x-for="s in availablePalette" :key="s.key">
                                    <button type="button" @click="addSection(s.key)"
                                            class="flex items-center gap-2 px-2.5 py-2 text-xs text-left text-gray-600 hover:text-gray-900 hover:bg-white rounded-lg transition-colors border border-transparent hover:border-gray-200">
                                        <span class="text-sm">📦</span>
                                        <span x-text="s.label"></span>
                                    </button>
                                </template>
                            </div>
                            <template x-if="availablePalette.length === 0">
                                <p class="text-xs text-gray-400 text-center py-3">Semua section sudah ditambahkan</p>
                            </template>
                        </div>
                    </template>

                    <hr class="border-gray-200">

                    {{-- === DESIGN ASSETS (collapsible) === --}}
                    <div x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 w-full text-left">
                            <svg :class="open ? 'rotate-90' : ''" class="w-3 h-3 text-gray-400 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Design Assets</span>
                        </button>
                        <div x-show="open" x-collapse class="pt-3 space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">CSS URL</label>
                                <input type="url" name="design_assets_css_url" value="{{ old('design_assets_css_url', $da['css_url'] ?? '') }}" placeholder="https://cdn.example.com/style.css"
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">JS URL</label>
                                <input type="url" name="design_assets_js_url" value="{{ old('design_assets_js_url', $da['js_url'] ?? '') }}" placeholder="https://cdn.example.com/script.js"
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Custom CSS</label>
                                <textarea name="design_assets_inline_css" rows="3" placeholder=".custom { color: red; }"
                                          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400 font-mono">{{ old('design_assets_inline_css', $da['inline_css'] ?? '') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Custom JS</label>
                                <textarea name="design_assets_inline_js" rows="3" placeholder="console.log('loaded');"
                                          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400 font-mono">{{ old('design_assets_inline_js', $da['inline_js'] ?? '') }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Primary Color</label>
                                    <input type="text" name="design_assets_color_primary" value="{{ old('design_assets_color_primary', $da['colors']['primary'] ?? '') }}" placeholder="#ff0000"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400 font-mono">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Secondary</label>
                                    <input type="text" name="design_assets_color_secondary" value="{{ old('design_assets_color_secondary', $da['colors']['secondary'] ?? '') }}" placeholder="#00ff00"
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400 font-mono">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    {{-- === VERSION (collapsible) === --}}
                    <div x-data="{ open: false }">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 w-full text-left">
                            <svg :class="open ? 'rotate-90' : ''" class="w-3 h-3 text-gray-400 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Version</span>
                        </button>
                        <div x-show="open" x-collapse class="pt-3 space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Version</label>
                                <input type="text" name="version" value="{{ old('version', $template->version ?? '1.0.0') }}"
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Changelog</label>
                                <textarea name="changelog" rows="2" placeholder="Catat perubahan pada versi ini"
                                          class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">{{ old('changelog', $template->changelog) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-200">

                    {{-- === PREMIUM (collapsible) === --}}
                    <div x-data="{ open: {{ old('is_premium', $template->is_premium) ? 'true' : 'false' }} }">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 w-full text-left">
                            <svg :class="open ? 'rotate-90' : ''" class="w-3 h-3 text-gray-400 transition-transform shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Premium</span>
                        </button>
                        <div x-show="open" x-collapse class="pt-3 space-y-3">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_premium" id="is_premium" value="1" {{ old('is_premium', $template->is_premium) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                                <label for="is_premium" class="text-sm font-medium text-gray-700">Template Premium</label>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1">Harga (Rp)</label>
                                <input type="number" name="price" min="0" step="1000" value="{{ old('price', $template->price) }}"
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="revenue_sharing_enabled" id="revenue_sharing_enabled" value="1" {{ old('revenue_sharing_enabled', $template->revenue_sharing_enabled) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-rose-500 focus:ring-rose-500">
                                <label for="revenue_sharing_enabled" class="text-sm text-gray-600">Revenue Sharing</label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CENTER: Live Preview Canvas --}}
                <div class="flex-1 overflow-y-auto bg-gray-100/50 p-4 lg:p-6">
                    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden"
                         :style="`--theme-h: ${currentColor.h}; --theme-s: ${currentColor.s}%; --theme-l: ${currentColor.l}%; font-family: ${currentFont.family};`"
                         :class="`bg-pattern-${bgPattern}`">
                        <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-100 flex items-center justify-between text-xs text-gray-500">
                            <span class="font-medium" x-text="sections.length + ' section' + (sections.length !== 1 ? 's' : '')"></span>
                            <button @click="openAddModal = true" class="text-rose-600 hover:text-rose-700 font-medium lg:hidden">+ Add</button>
                        </div>

                        <template x-if="!sections.length">
                            <div class="text-center py-16 px-4">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <p class="text-sm text-gray-400">Add sections from the left panel</p>
                            </div>
                        </template>

                        <template x-for="(sec, i) in sections" :key="sec.key">
                            <div class="relative group">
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
                                <div @click="select(i)" class="cursor-pointer transition-all duration-150" :class="{ 'opacity-60': dragOver === i }">
                                    <div :class="selected === i ? 'ring-2 ring-rose-400 ring-inset' : ''">
                                        <div class="[&_a]:pointer-events-none [&_button]:pointer-events-none [&_input]:pointer-events-none [&_textarea]:pointer-events-none [&_select]:pointer-events-none select-none" x-html="sectionHtml[sec.key]"></div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="sections.length > 0">
                            <div class="text-center py-3 border-t border-gray-100">
                                <button @click="openAddModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    Add Section
                                </button>
                            </div>
                        </template>
                    </div>
                    <p class="text-center text-[10px] text-gray-400 mt-3 hidden lg:block">Click a section to configure it</p>
                </div>

                {{-- RIGHT: Settings Panel --}}
                <div class="w-72 shrink-0 bg-white border-l border-gray-200 overflow-y-auto p-4 space-y-5 hidden lg:block">
                    <template x-if="selectedSection">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                                <span class="w-5 h-5 rounded bg-rose-100 text-rose-600 flex items-center justify-center text-xs font-bold" x-text="(selected ?? 0) + 1"></span>
                                <span x-text="getLabel(selectedSection.key)"></span>
                            </h3>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Layout</label>
                                <select x-model="selectedSection.layout" @change="changeLayout(selected)" class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    <template x-for="l in getLayouts(selectedSection.key)" :key="l">
                                        <option :value="l" x-text="l.charAt(0).toUpperCase() + l.slice(1).replace('-', ' ')"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Animation</label>
                                <select x-model="selectedSection.animation" @change="save()" class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    <template x-for="a in animations" :key="a">
                                        <option :value="a" x-text="a.charAt(0).toUpperCase() + a.slice(1)"></option>
                                    </template>
                                </select>
                            </div>
                            <button @click="removeSection(selected)" class="w-full py-2 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">Remove</button>
                        </div>
                    </template>

                    <template x-if="!selectedSection">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-3">Theme</h3>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-500 mb-2">Color</label>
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
                                <select x-model="fontFamily" @change="saveTheme()" class="w-full text-sm border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-rose-400 focus:border-rose-400">
                                    <template x-for="(f, key) in fontOptions" :key="key">
                                        <option :value="key" x-text="f.label"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Pattern</label>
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
                        <button type="button" @click="openAddModal = false" class="p-1 text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <div class="space-y-1">
                        <template x-for="s in palette" :key="s.key">
                            <template x-if="!sections.some(s2 => s2.key === s.key)">
                                <button type="button" @click="addSection(s.key); openAddModal = false"
                                        class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-left text-gray-700 hover:bg-rose-50 hover:text-rose-700 rounded-lg transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-500" x-text="s.label.charAt(0)"></span>
                                    <div>
                                        <p class="font-medium" x-text="s.label"></p>
                                        <p class="text-xs text-gray-400" x-text="Object.keys(s.layouts).length + ' layouts'"></p>
                                    </div>
                                </button>
                            </template>
                        </template>
                        <template x-if="palette.every(s => sections.some(s2 => s2.key === s.key))">
                            <p class="text-sm text-gray-400 text-center py-6">All sections added</p>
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
    </form>

    @push('scripts')
    <script>
    function editor() {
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
            thumbnailPreview: null,
            existingThumbnail: {{ $template->getThumbnailUrl() ? 'true' : 'false' }},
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
                this.sections.push({ key: key, layout: s.default_layout, animation: 'fade-up' })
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
                    if (data.html) this.sectionHtml[key] = data.html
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

            previewThumbnail(ev) {
                const file = ev.target.files[0]
                if (!file) return
                const reader = new FileReader()
                reader.onload = (e) => { this.thumbnailPreview = e.target.result }
                reader.readAsDataURL(file)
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
                        sections: this.sections.map(s => ({ key: s.key, layout: s.layout, animation: s.animation })),
                    }),
                })
                .then(r => r.json())
                .then(data => { if (data.success) this.showToast('Saved!') })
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
                .then(data => { if (data.success) this.showToast('Theme saved!') })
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

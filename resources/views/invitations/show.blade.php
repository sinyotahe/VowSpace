<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->groom_name }} & {{ $invitation->bride_name }} - Wedding Invitation</title>
    <meta name="description" content="Wedding invitation of {{ $invitation->groom_name }} & {{ $invitation->bride_name }}">
    <meta property="og:title" content="{{ $invitation->groom_name }} & {{ $invitation->bride_name }} - Wedding Invitation">
    <meta property="og:description" content="Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($invitation->getFirstMediaUrl('cover'))
        <meta property="og:image" content="{{ $invitation->getFirstMediaUrl('cover') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif
    @if($invitation->wedding_date)
        <meta property="og:updated_time" content="{{ $invitation->wedding_date->format('c') }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $invitation->groom_name }} & {{ $invitation->bride_name }} - Wedding Invitation">
    <meta name="twitter:description" content="Wedding invitation of {{ $invitation->groom_name }} & {{ $invitation->bride_name }}">
    @if($invitation->getFirstMediaUrl('cover'))
        <meta name="twitter:image" content="{{ $invitation->getFirstMediaUrl('cover') }}">
    @endif
    <!-- Schema.org markup -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Event",
        "name": "Wedding of {{ $invitation->groom_name }} & {{ $invitation->bride_name }}",
        "description": "Wedding ceremony",
        @if($invitation->wedding_date)
        "startDate": "{{ $invitation->wedding_date->format('c') }}",
        @endif
        @if($invitation->venue_address)
        "location": {
            "@type": "Place",
            "name": "{{ $invitation->venue_name ?? 'Venue' }}",
            "address": "{{ $invitation->venue_address }}"
        },
        @endif
        "eventStatus": "https://schema.org/EventScheduled"
    }
    </script>

    @php
        $themeColors = [
            'rose' => ['h' => 339, 's' => 90, 'l' => 50],
            'pink' => ['h' => 340, 's' => 82, 'l' => 52],
            'red' => ['h' => 0, 's' => 84, 'l' => 60],
            'orange' => ['h' => 24, 's' => 95, 'l' => 53],
            'amber' => ['h' => 42, 's' => 96, 'l' => 50],
            'emerald' => ['h' => 160, 's' => 84, 'l' => 39],
            'teal' => ['h' => 180, 's' => 80, 'l' => 42],
            'cyan' => ['h' => 200, 's' => 90, 'l' => 50],
            'blue' => ['h' => 220, 's' => 90, 'l' => 50],
            'indigo' => ['h' => 240, 's' => 80, 'l' => 55],
            'purple' => ['h' => 280, 's' => 80, 'l' => 55],
            'violet' => ['h' => 300, 's' => 70, 'l' => 55],
        ];
        $tc = $themeColors[$invitation->theme_color] ?? $themeColors['rose'];
        $fonts = [
            'figtree' => ['family' => "'Figtree', sans-serif", 'url' => 'figtree:300,400,500,600,700'],
            'playfair-display,inter' => ['family' => "'Playfair Display', 'Inter', serif", 'url' => 'playfair-display:400,500,600,700|inter:300,400,500'],
            'cormorant-garamond,source-sans-3' => ['family' => "'Cormorant Garamond', 'Source Sans 3', serif", 'url' => 'cormorant-garamond:400,500,600,700|source-sans-3:300,400,500'],
            'lora,inter' => ['family' => "'Lora', 'Inter', serif", 'url' => 'lora:400,500,600|inter:300,400,500'],
            'poppins' => ['family' => "'Poppins', sans-serif", 'url' => 'poppins:300,400,500,600,700'],
            'dm-serif-display,dm-sans' => ['family' => "'DM Serif Display', 'DM Sans', serif", 'url' => 'dm-serif-display:400|dm-sans:300,400,500'],
        ];
        $fk = $invitation->font_family ?? 'figtree';
        $fo = $fonts[$fk] ?? $fonts['figtree'];
        $musicSource = $invitation->getMusicUrl() ?: $invitation->music_url;
    @endphp
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family={{ $fo['url'] }}&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root { --theme-h: {{ $tc['h'] }}; --theme-s: {{ $tc['s'] }}%; --theme-l: {{ $tc['l'] }}%; }
        .font-invitation { font-family: {!! $fo['family'] !!}; }
        .splash-fade { transition: opacity 0.8s ease, transform 0.8s ease; }
        .nav-active { color: hsl(var(--theme-h), var(--theme-s), var(--theme-l)); }
        .bg-pattern-dots { background-image: radial-gradient(circle, #e5e7eb 1px, transparent 1px); background-size: 16px 16px; }
        .bg-pattern-lines { background: repeating-linear-gradient(0deg, transparent, transparent 20px, #f9fafb 20px, #f9fafb 21px); }
        .bg-pattern-grid { background-image: linear-gradient(#f3f4f6 1px, transparent 1px), linear-gradient(90deg, #f3f4f6 1px, transparent 1px); background-size: 20px 20px; }
        .bg-pattern-crosshatch { background-image: repeating-linear-gradient(45deg, #f3f4f6 0px, #f3f4f6 2px, transparent 2px, transparent 8px), repeating-linear-gradient(-45deg, #f3f4f6 0px, #f3f4f6 2px, transparent 2px, transparent 8px); }
        .bg-pattern-diagonal { background: repeating-linear-gradient(45deg, transparent, transparent 10px, #f9fafb 10px, #f9fafb 11px); }
    </style>

    @if($invitation->template && $invitation->template->design_assets)
        @php $assets = $invitation->template->design_assets; @endphp
        @php
            $cssUrl = $assets['css_url'] ?? $assets['css'] ?? null;
            $jsUrl = $assets['js_url'] ?? $assets['js'] ?? null;
        @endphp
        @if(!empty($cssUrl))
            <link href="{{ $cssUrl }}" rel="stylesheet">
        @endif
        @if(!empty($jsUrl))
            <script src="{{ $jsUrl }}" defer></script>
        @endif
        @if(!empty($assets['inline_css']))
            <style>{{ $assets['inline_css'] }}</style>
        @endif
        @if(!empty($assets['inline_js']))
            <script>{{ $assets['inline_js'] }}</script>
        @endif
    @endif
    @php
        $colorOverride = $invitation->template?->design_assets['colors'] ?? [];
    @endphp
    @if(!empty($colorOverride))
        <style>
            :root {
                @if(!empty($colorOverride['primary']))
                    --theme-h: {{ hexToHsl($colorOverride['primary'])[0] }};
                    --theme-s: {{ hexToHsl($colorOverride['primary'])[1] }}%;
                    --theme-l: {{ hexToHsl($colorOverride['primary'])[2] }}%;
                @endif
            }
        </style>
    @endif
</head>
<body class="font-invitation antialiased bg-white text-gray-900 bg-pattern-{{ $invitation->background_pattern ?? 'none' }}">
    <div id="app" x-data="{
        coverOpened: false,
        musicPlaying: false,
        audio: null,
        activeNav: 'hero',

        openInvitation() {
            this.coverOpened = true
            if ({{ $musicSource ? 'true' : 'false' }}) {
                setTimeout(() => this.toggleMusic(), 1000)
            }
            setTimeout(() => {
                const el = document.getElementById('hero')
                if (el) el.scrollIntoView({ behavior: 'smooth' })
            }, 600)
        },

        toggleMusic() {
            if (!this.audio) {
                this.audio = new Audio('{{ str_replace("'", "\u0027", $musicSource ?? '') }}')
                if (this.audio) this.audio.loop = true
            }
            if (!this.audio) return
            if (this.musicPlaying) { this.audio.pause() }
            else { this.audio.play().catch(() => {}) }
            this.musicPlaying = !this.musicPlaying
        },

        scrollTo(id) {
            this.activeNav = id
            const el = document.getElementById(id)
            if (el) el.scrollIntoView({ behavior: 'smooth' })
        },

        copyText(text) {
            navigator.clipboard.writeText(text).then(() => {
                this.$dispatch('toast', { type: 'success', message: 'Nomor rekening berhasil disalin!' })
            })
        }
    }">
        <!-- Splash Screen / Cover -->
        <div x-show="!coverOpened" x-cloak
             class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden splash-fade"
             :class="coverOpened ? 'opacity-0 scale-105' : 'opacity-100 scale-100'">
            @if($invitation->getFirstMediaUrl('cover'))
                <img src="{{ $invitation->getFirstMediaUrl('cover') }}" alt="Cover" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/80"></div>
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-rose-400 via-rose-500 to-pink-700"></div>
            @endif

            <div class="relative z-10 text-center text-white px-6 max-w-lg">
                <p class="text-xs md:text-sm tracking-[0.25em] uppercase opacity-70 mb-4">The Wedding of</p>
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold leading-tight">{{ $invitation->groom_name }}</h1>
                <div class="flex items-center justify-center gap-3 my-4">
                    <span class="w-10 h-px bg-white/40"></span>
                    <span class="text-xl md:text-2xl text-rose-200">&</span>
                    <span class="w-10 h-px bg-white/40"></span>
                </div>
                <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold leading-tight">{{ $invitation->bride_name }}</h1>

                @if($invitation->wedding_date)
                    <p class="text-sm md:text-base text-white/80 mt-6">{{ $invitation->wedding_date->format('l, d F Y') }}</p>
                @endif

                <button @click="openInvitation"
                        class="mt-10 px-8 py-3.5 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white text-sm font-semibold rounded-full border border-white/40 transition-all duration-300 hover:scale-105 active:scale-95">
                    Buka Undangan
                </button>

                <div class="mt-8 animate-bounce">
                    <svg class="w-5 h-5 mx-auto text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div id="content" x-show="coverOpened" x-cloak class="splash-fade pb-16 md:pb-24" x-transition:enter.duration.800ms>
            @php $sections = $invitation->sections->keyBy('section_key'); @endphp

            @foreach($invitation->sections as $section)
                @php
                    $sectionConfig = config("sections.{$section->section_key}");
                    $layoutView = $sectionConfig['layouts'][$section->layout]['view'] ?? ($sectionConfig['layouts'][$sectionConfig['default_layout']]['view'] ?? 'invitations.public.' . $section->section_key);
                    $anim = $section->animation ?? 'fade-up';
                @endphp
                @if($anim !== 'none')
                    <div data-aos="{{ $anim }}">
                @endif
                @include($layoutView)
                @if($anim !== 'none')
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Bottom Navigation -->
        <nav x-show="coverOpened" x-cloak
             class="fixed bottom-0 inset-x-0 z-50 bg-white border-t border-gray-200 shadow-[0_-4px_20px_rgba(0,0,0,0.06)] pb-[env(safe-area-inset-bottom,0px)]">
            <div class="flex justify-evenly items-center px-1 md:px-4 py-1 md:py-2 max-w-lg mx-auto">
                @php
                    $navItems = [
                        ['id' => 'hero', 'label' => 'Home', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />'],
                        ['id' => 'couple', 'label' => 'Pasangan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />'],
                        ['id' => 'event', 'label' => 'Acara', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />'],
                        ['id' => 'gallery', 'label' => 'Galeri', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.41a2.25 2.25 0 013.182 0l2.909 2.91m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />'],
                        ['id' => 'rsvp', 'label' => 'RSVP', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                        ['id' => 'gift', 'label' => 'Hadiah', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <button @click="scrollTo('{{ $item['id'] }}')"
                            :class="activeNav === '{{ $item['id'] }}' ? 'text-rose-600' : 'text-gray-500'"
                             class="flex flex-col items-center gap-0.5 px-1 md:px-3 py-0.5 md:py-1.5 min-w-0 flex-1 relative transition-colors duration-150">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            {!! $item['icon'] !!}
                        </svg>
                        <span class="text-[9px] md:text-[10px] leading-tight font-medium whitespace-nowrap">{{ $item['label'] }}</span>
                        <span :class="activeNav === '{{ $item['id'] }}' ? 'opacity-100 w-4' : 'opacity-0 w-0'" class="h-0.5 bg-rose-500 rounded-full transition-all duration-300 mt-0.5"></span>
                    </button>
                @endforeach
            </div>
        </nav>

        <!-- Floating music button -->
        <button x-show="coverOpened" x-cloak
                @click="toggleMusic"
                class="fixed bottom-20 right-6 z-50 w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition-all duration-300"
                :class="musicPlaying ? 'bg-rose-500 text-white shadow-rose-200' : 'bg-white text-gray-600 border border-gray-200'">
            <svg x-show="!musicPlaying" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <svg x-show="musicPlaying" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 9.563C9 9.252 9.252 9 9.563 9h.874c.311 0 .563.252.563.563v4.874c0 .311-.252.563-.563.563h-.874A.563.563 0 019 14.437V9.563zM12 9.563c0-.311.252-.563.563-.563h.874c.311 0 .563.252.563.563v4.874c0 .311-.252.563-.563.563h-.874a.563.563 0 01-.563-.563V9.563z" />
            </svg>
        </button>

        <!-- Toast -->
        <div x-data="toastManager"
             x-show="coverOpened"
             x-cloak
             @if(session('success'))
                 x-init="$nextTick(() => add('success', '{{ str_replace("'", "\u0027", session('success')) }}'))"
             @endif
             @toast.window="add($event.detail.type, $event.detail.message)"
             class="fixed top-6 right-6 z-[60] space-y-2 pointer-events-none">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-show="true"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-4"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 translate-x-4"
                     :class="toast.type === 'error' ? 'bg-red-600' : 'bg-emerald-600'"
                     class="px-5 py-3 text-white text-sm font-medium rounded-xl shadow-lg flex items-center gap-3 min-w-[280px] max-w-sm pointer-events-auto">
                    <span x-text="toast.message"></span>
                    <button @click="remove(toast.id)" class="ml-auto shrink-0 opacity-70 hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </template>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

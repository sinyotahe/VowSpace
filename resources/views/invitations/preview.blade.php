<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->groom_name }} & {{ $invitation->bride_name }} - Preview</title>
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
    @endphp
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family={{ $fo['url'] }}&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --theme-h: {{ $tc['h'] }}; --theme-s: {{ $tc['s'] }}%; --theme-l: {{ $tc['l'] }}%; }
        .font-invitation { font-family: {{ $fo['family'] }}; }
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
</head>
<body class="font-invitation antialiased bg-white text-gray-900 bg-pattern-{{ $invitation->background_pattern ?? 'none' }}">
    @php $sections = $invitation->sections->keyBy('section_key'); @endphp

    @foreach($invitation->sections as $section)
        @php
            $sectionConfig = config("sections.{$section->section_key}");
            $layoutView = $sectionConfig['layouts'][$section->layout]['view'] ?? ($sectionConfig['layouts'][$sectionConfig['default_layout']]['view'] ?? 'invitations.public.' . $section->section_key);
        @endphp
        @include($layoutView)
    @endforeach

    @stack('scripts')
</body>
</html>

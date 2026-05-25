<?php

return [
    'hero' => [
        'label' => 'Hero / Cover',
        'layouts' => [
            'fullscreen' => ['label' => 'Fullscreen', 'view' => 'invitations.public.hero', 'editor' => 'invitations.sections.hero'],
            'split' => ['label' => 'Split', 'view' => 'invitations.public.hero-split', 'editor' => 'invitations.sections.hero'],
            'centered' => ['label' => 'Centered', 'view' => 'invitations.public.hero-centered', 'editor' => 'invitations.sections.hero'],
            'video-bg' => ['label' => 'Video Background', 'view' => 'invitations.public.hero-video-bg', 'editor' => 'invitations.sections.hero'],
            'slider' => ['label' => 'Image Slider', 'view' => 'invitations.public.hero-slider', 'editor' => 'invitations.sections.hero'],
            'overlay' => ['label' => 'Overlay', 'view' => 'invitations.public.hero-overlay', 'editor' => 'invitations.sections.hero'],
        ],
        'default_layout' => 'fullscreen',
    ],
    'couple' => [
        'label' => 'Profil Pasangan',
        'layouts' => [
            'default' => ['label' => 'Default', 'view' => 'invitations.public.couple', 'editor' => 'invitations.sections.couple'],
            'quote' => ['label' => 'Quote Style', 'view' => 'invitations.public.couple-quote', 'editor' => 'invitations.sections.couple'],
            'timeline' => ['label' => 'Journey Timeline', 'view' => 'invitations.public.couple-timeline', 'editor' => 'invitations.sections.couple'],
        ],
        'default_layout' => 'default',
    ],
    'event' => [
        'label' => 'Info Acara',
        'layouts' => [
            'default' => ['label' => 'Default', 'view' => 'invitations.public.event', 'editor' => 'invitations.sections.event'],
            'multiple-event' => ['label' => 'Multiple Events', 'view' => 'invitations.public.event-multiple', 'editor' => 'invitations.sections.event'],
            'schedule' => ['label' => 'Schedule Timeline', 'view' => 'invitations.public.event-schedule', 'editor' => 'invitations.sections.event'],
        ],
        'default_layout' => 'default',
    ],
    'countdown' => [
        'label' => 'Countdown',
        'layouts' => [
            'basic' => ['label' => 'Basic', 'view' => 'invitations.public.countdown', 'editor' => 'invitations.sections.countdown'],
            'animated' => ['label' => 'Animated', 'view' => 'invitations.public.countdown-animated', 'editor' => 'invitations.sections.countdown'],
            'circular' => ['label' => 'Circular', 'view' => 'invitations.public.countdown-circular', 'editor' => 'invitations.sections.countdown'],
            'cinematic' => ['label' => 'Cinematic', 'view' => 'invitations.public.countdown-cinematic', 'editor' => 'invitations.sections.countdown'],
            'floating' => ['label' => 'Floating', 'view' => 'invitations.public.countdown-floating', 'editor' => 'invitations.sections.countdown'],
        ],
        'default_layout' => 'basic',
    ],
    'story' => [
        'label' => 'Love Story',
        'layouts' => [
            'default' => ['label' => 'Default', 'view' => 'invitations.public.story', 'editor' => 'invitations.sections.story'],
        ],
        'default_layout' => 'default',
    ],
    'gallery' => [
        'label' => 'Galeri Foto',
        'layouts' => [
            'grid' => ['label' => 'Grid', 'view' => 'invitations.public.gallery', 'editor' => 'invitations.sections.gallery'],
            'masonry' => ['label' => 'Masonry', 'view' => 'invitations.public.gallery-masonry', 'editor' => 'invitations.sections.gallery'],
            'carousel' => ['label' => 'Carousel', 'view' => 'invitations.public.gallery-carousel', 'editor' => 'invitations.sections.gallery'],
        ],
        'default_layout' => 'grid',
    ],
    'video' => [
        'label' => 'Video',
        'layouts' => [
            'default' => ['label' => 'Default', 'view' => 'invitations.public.video', 'editor' => 'invitations.sections.video'],
        ],
        'default_layout' => 'default',
    ],
    'rsvp' => [
        'label' => 'RSVP',
        'layouts' => [
            'inline' => ['label' => 'Inline', 'view' => 'invitations.public.rsvp', 'editor' => 'invitations.sections.rsvp'],
            'modal' => ['label' => 'Modal', 'view' => 'invitations.public.rsvp-modal', 'editor' => 'invitations.sections.rsvp'],
        ],
        'default_layout' => 'inline',
    ],
    'wishes' => [
        'label' => 'Ucapan',
        'layouts' => [
            'card' => ['label' => 'Card', 'view' => 'invitations.public.wishes', 'editor' => 'invitations.sections.wishes'],
            'infinite-scroll' => ['label' => 'Infinite Scroll', 'view' => 'invitations.public.wishes-infinite', 'editor' => 'invitations.sections.wishes'],
        ],
        'default_layout' => 'card',
    ],
    'gift' => [
        'label' => 'Hadiah',
        'layouts' => [
            'bank' => ['label' => 'Bank & QRIS', 'view' => 'invitations.public.gift', 'editor' => 'invitations.sections.gift'],
            'qris-only' => ['label' => 'QRIS Only', 'view' => 'invitations.public.gift-qris', 'editor' => 'invitations.sections.gift'],
        ],
        'default_layout' => 'bank',
    ],
    'maps' => [
        'label' => 'Lokasi / Maps',
        'layouts' => [
            'default' => ['label' => 'Default', 'view' => 'invitations.public.maps', 'editor' => 'invitations.sections.maps'],
        ],
        'default_layout' => 'default',
    ],
    'footer' => [
        'label' => 'Footer',
        'layouts' => [
            'minimal' => ['label' => 'Minimal', 'view' => 'invitations.public.footer', 'editor' => 'invitations.sections.footer'],
            'elegant' => ['label' => 'Elegant', 'view' => 'invitations.public.footer-elegant', 'editor' => 'invitations.sections.footer'],
        ],
        'default_layout' => 'minimal',
    ],
];

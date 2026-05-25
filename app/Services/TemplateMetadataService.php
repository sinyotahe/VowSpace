<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\Template;
use Illuminate\Support\Arr;

class TemplateMetadataService
{
    protected array $defaults = [
        'theme_color' => 'rose',
        'font_family' => 'figtree',
        'background_pattern' => 'none',
    ];

    protected array $allSectionKeys = ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'];

    protected array $defaultLayouts = [
        'hero' => 'fullscreen', 'couple' => 'default', 'event' => 'default',
        'countdown' => 'basic', 'story' => 'default', 'gallery' => 'grid',
        'video' => 'default', 'rsvp' => 'inline', 'wishes' => 'card',
        'gift' => 'bank', 'maps' => 'default', 'footer' => 'minimal',
    ];

    protected array $categorySectionKeys = [
        'elegan' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'romantis' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'islami' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'modern' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'elegant' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'floral' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'minimalist' => ['hero', 'couple', 'event', 'gallery', 'rsvp', 'wishes', 'footer'],
        'luxury' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'islamic' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
        'traditional' => ['hero', 'couple', 'event', 'countdown', 'story', 'gallery', 'video', 'rsvp', 'wishes', 'gift', 'maps', 'footer'],
    ];

    public function getSupportedSections(?Template $template): array
    {
        return array_map(fn($s) => is_string($s) ? $s : ($s['key'] ?? ''), $this->getSectionConfigs($template));
    }

    public function getSectionConfigs(?Template $template): array
    {
        if (!$template || !$template->theme_config) {
            return $this->buildDefaultConfigs(null);
        }

        $config = $template->theme_config;
        $stored = $config['supported_sections'] ?? null;

        if (is_array($stored) && !empty($stored)) {
            $first = $stored[array_key_first($stored)];
            if (is_array($first) && isset($first['key'])) {
                return $stored;
            }
            if (is_string($first)) {
                return $this->buildDefaultConfigs($stored);
            }
        }

        return $this->buildDefaultConfigs(null);
    }

    protected function buildDefaultConfigs(?array $keys): array
    {
        $cfg = config('sections', []);
        $targetKeys = $keys ?? array_keys($cfg);

        return array_values(array_filter(array_map(fn($k) => [
            'key' => $k,
            'layout' => $this->defaultLayouts[$k] ?? ($cfg[$k]['default_layout'] ?? 'default'),
            'animation' => 'fade-up',
        ], $targetKeys), fn($s) => isset($cfg[$s['key']])));
    }

    public function applyDefaults(Invitation $invitation, ?Template $template): void
    {
        if (!$template || !$template->theme_config) {
            return;
        }

        $config = $template->theme_config;
        $update = [];

        if (isset($config['theme_color'])) {
            $update['theme_color'] = $config['theme_color'];
        }
        if (isset($config['font_family'])) {
            $update['font_family'] = $config['font_family'];
        }
        if (isset($config['suggested_pattern'])) {
            $update['background_pattern'] = $config['suggested_pattern'];
        }

        if (!empty($update)) {
            $invitation->update($update);
        }
    }

    public function getDefaultsForTemplate(Template $template): array
    {
        $config = $template->theme_config;

        return [
            'theme_color' => $config['theme_color'] ?? $this->defaults['theme_color'],
            'font_family' => $config['font_family'] ?? $this->defaults['font_family'],
            'background_pattern' => $config['suggested_pattern'] ?? $this->defaults['background_pattern'],
        ];
    }

    public function enrichThemeConfig(array $existing = []): array
    {
        $category = strtolower($existing['category'] ?? '');
        $keys = $this->categorySectionKeys[$category] ?? $this->allSectionKeys;

        if (!isset($existing['supported_sections'])) {
            $existing['supported_sections'] = $this->buildDefaultConfigs($keys);
        }

        return array_merge([
            'theme_color' => 'rose',
            'font_family' => 'figtree',
            'suggested_pattern' => 'none',
            'recommended_colors' => ['rose', 'pink', 'emerald', 'blue', 'amber'],
            'recommended_fonts' => ['figtree', 'playfair-display,inter', 'cormorant-garamond,source-sans-3'],
        ], $existing);
    }
}

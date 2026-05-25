<?php

namespace App\Http\Controllers\Designer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationSection;
use App\Models\Template;
use App\Services\TemplateMetadataService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    /**
     * Display a listing of the designer's templates.
     */
    public function index()
    {
        $templates = auth()->user()->templates()
            ->withCount(['invitations as invitations_count'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('designer.templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create()
    {
        return view('designer.templates.create');
    }

    /**
     * Store a newly created template in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Elegant,Islamic,Minimalist,Modern,Luxury,Floral,Traditional',
            'preview_color' => 'required|string|max:255',
            'is_premium' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'revenue_sharing_enabled' => 'boolean',
            'features' => 'nullable|json',
            'design_assets' => 'nullable|json',
            'theme_config' => 'nullable|json',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';
        $validated['is_premium'] = $request->boolean('is_premium');
        $validated['revenue_sharing_enabled'] = $request->boolean('revenue_sharing_enabled');

        if ($request->filled('theme_config')) {
            $validated['theme_config'] = json_decode($request->input('theme_config'), true);
        }

        $validated['price'] = (float)($validated['price'] ?? 0);
        unset($validated['thumbnail']);

        $template = auth()->user()->templates()->create($validated);

        if ($request->hasFile('thumbnail')) {
            $template->addMediaFromRequest('thumbnail')
                ->toMediaCollection('thumbnail');
        }

        return redirect()->route('designer.templates.edit', $template)
            ->with('success', 'Template berhasil dibuat. Silakan lanjutkan desain.');
    }

    /**
     * Display the specified template.
     */
    public function show(Template $template)
    {
        return redirect()->route('designer.templates.index');
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(Template $template)
    {
        if ($template->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $sectionConfigs = app(TemplateMetadataService::class)->getSectionConfigs($template);
        $allSections = config('sections', []);
        $palette = [];
        foreach ($allSections as $key => $cfg) {
            $palette[] = [
                'key' => $key,
                'label' => $cfg['label'],
                'layouts' => array_map(fn($l) => $l['label'], $cfg['layouts']),
                'default_layout' => $cfg['default_layout'] ?? 'default',
            ];
        }

        $sectionHtmls = $this->renderSectionPreviews($template, $sectionConfigs);

        return view('designer.templates.edit', compact('template', 'sectionConfigs', 'sectionHtmls', 'palette'));
    }

    /**
     * Update the specified template in storage.
     */
    public function update(Request $request, Template $template)
    {
        // Ensure the template belongs to the current designer
        if ($template->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Elegant,Islamic,Minimalist,Modern,Luxury,Floral,Traditional',
            'preview_color' => 'required|string|max:255',
            'is_premium' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'revenue_sharing_enabled' => 'boolean',
            'features' => 'nullable|json',
            'thumbnail' => 'nullable|image|max:2048',
            'version' => 'nullable|string|max:20',
            'changelog' => 'nullable|string',
            'design_assets_css_url' => 'nullable|url|max:500',
            'design_assets_js_url' => 'nullable|url|max:500',
            'design_assets_inline_css' => 'nullable|string',
            'design_assets_inline_js' => 'nullable|string',
            'design_assets_color_primary' => 'nullable|string|max:20',
            'design_assets_color_secondary' => 'nullable|string|max:20',
        ]);

        $validated['is_premium'] = $request->boolean('is_premium');
        $validated['revenue_sharing_enabled'] = $request->boolean('revenue_sharing_enabled');
        $validated['price'] = (float)($validated['price'] ?? 0);
        unset($validated['thumbnail']);

        $designAssets = array_filter([
            'css_url' => $request->input('design_assets_css_url'),
            'js_url' => $request->input('design_assets_js_url'),
            'inline_css' => $request->input('design_assets_inline_css'),
            'inline_js' => $request->input('design_assets_inline_js'),
            'colors' => array_filter([
                'primary' => $request->input('design_assets_color_primary'),
                'secondary' => $request->input('design_assets_color_secondary'),
            ]),
        ]);
        $validated['design_assets'] = !empty($designAssets) ? $designAssets : null;

        unset(
            $validated['design_assets_css_url'],
            $validated['design_assets_js_url'],
            $validated['design_assets_inline_css'],
            $validated['design_assets_inline_js'],
            $validated['design_assets_color_primary'],
            $validated['design_assets_color_secondary'],
        );

        $template->bumpVersion($request->input('version_type', 'minor'));

        $template->update($validated);

        if ($request->hasFile('thumbnail')) {
            $template->addMediaFromRequest('thumbnail')
                ->toMediaCollection('thumbnail');
        }

        return redirect()->route('designer.templates.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    public function builder(Template $template)
    {
        if ($template->user_id !== auth()->id()) {
            abort(403);
        }

        $sectionConfigs = app(TemplateMetadataService::class)->getSectionConfigs($template);
        $allSections = config('sections', []);
        $palette = [];
        foreach ($allSections as $key => $cfg) {
            $palette[] = [
                'key' => $key,
                'label' => $cfg['label'],
                'layouts' => array_map(fn($l) => $l['label'], $cfg['layouts']),
                'default_layout' => $cfg['default_layout'] ?? 'default',
            ];
        }

        $sectionHtmls = $this->renderSectionPreviews($template, $sectionConfigs);

        return view('designer.templates.builder', compact('template', 'sectionConfigs', 'sectionHtmls', 'palette'));
    }

    protected function renderSectionPreviews(Template $template, array $sectionConfigs): array
    {
        $invitation = $this->buildDemoInvitation($template);
        $virtualSections = [];

        foreach ($sectionConfigs as $i => $cfg) {
            $section = new InvitationSection();
            $section->section_key = $cfg['key'];
            $section->sort_order = $i;
            $section->is_enabled = true;
            $section->layout = $cfg['layout'];
            $section->animation = $cfg['animation'];
            $section->content = [];
            $virtualSections[] = $section;
        }

        $invitation->setRelation('sections', collect($virtualSections));

        $htmls = [];
        foreach ($virtualSections as $section) {
            $htmls[$section->section_key] = $this->renderSingleSection($invitation, $section);
        }

        return $htmls;
    }

    protected function renderSingleSection(Invitation $invitation, InvitationSection $section): string
    {
        $sectionConfig = config("sections.{$section->section_key}");
        if (!$sectionConfig) {
            return '<div class="p-4 text-red-500 text-sm">Unknown section: ' . e($section->section_key) . '</div>';
        }

        $layoutView = $sectionConfig['layouts'][$section->layout]['view']
            ?? ($sectionConfig['layouts'][$sectionConfig['default_layout']]['view']
            ?? 'invitations.public.' . $section->section_key);

        try {
            return view()->make($layoutView, compact('invitation', 'section'))->render();
        } catch (\Exception $e) {
            return '<div class="p-4 text-red-500 text-sm">Error: ' . e($e->getMessage()) . '</div>';
        }
    }

    protected function buildDemoInvitation(Template $template): Invitation
    {
        $invitation = new Invitation();
        $invitation->groom_name = 'Budi';
        $invitation->groom_fullname = 'Budi Hartono';
        $invitation->groom_parents = 'Bpk. Hartono & Ibu Sari';
        $invitation->bride_name = 'Anna';
        $invitation->bride_fullname = 'Anna Wijaya';
        $invitation->bride_parents = 'Bpk. Wijaya & Ibu Ratna';
        $invitation->wedding_date = now()->addMonths(3);
        $invitation->wedding_time = '10:00 WIB';
        $invitation->venue_name = 'Grand Hall Hotel';
        $invitation->venue_address = 'Jl. Merdeka No. 123, Jakarta';
        $invitation->venue_map_url = '#';
        $invitation->google_maps_url = '#';
        $invitation->theme_color = $template->theme_config['theme_color'] ?? 'rose';
        $invitation->font_family = $template->theme_config['font_family'] ?? 'figtree';
        $invitation->background_pattern = $template->theme_config['suggested_pattern'] ?? 'none';
        $invitation->quote_text = '"Dan di antara tanda-tanda kekuasaan-Nya ialah dia menciptakan untukmu pasangan hidup dari jenismu sendiri..." (QS. Ar-Rum: 21)';
        $invitation->slug = 'demo-invitation';
        $invitation->setRelation('template', $template);

        return $invitation;
    }

    public function renderSection(Request $request, Template $template)
    {
        if ($template->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'section_key' => 'required|string',
            'layout' => 'required|string',
            'animation' => 'required|string',
        ]);

        $sectionConfigs = app(TemplateMetadataService::class)->getSectionConfigs($template);
        $invitation = $this->buildDemoInvitation($template);

        $section = new InvitationSection();
        $section->section_key = $request->section_key;
        $section->layout = $request->layout;
        $section->animation = $request->animation;
        $section->content = [];
        $section->sort_order = 0;
        $section->is_enabled = true;

        $html = $this->renderSingleSection($invitation, $section);

        return response()->json(['html' => $html]);
    }

    public function saveSections(Request $request, Template $template)
    {
        if ($template->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'sections' => 'required|array',
            'sections.*.key' => 'required|string',
            'sections.*.layout' => 'required|string',
            'sections.*.animation' => 'required|string',
        ]);

        $themeConfig = $template->theme_config ?? [];
        $themeConfig['supported_sections'] = $validated['sections'];
        $template->update(['theme_config' => $themeConfig]);

        return response()->json(['success' => true]);
    }

    public function saveTheme(Request $request, Template $template)
    {
        if ($template->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'theme_color' => 'nullable|string|max:50',
            'font_family' => 'nullable|string|max:100',
            'suggested_pattern' => 'nullable|string|max:50',
        ]);

        $themeConfig = $template->theme_config ?? [];
        foreach (['theme_color', 'font_family', 'suggested_pattern'] as $field) {
            if ($request->has($field)) {
                $themeConfig[$field] = $validated[$field];
            }
        }
        $template->update(['theme_config' => $themeConfig]);

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified template from storage.
     */
    public function destroy(Template $template)
    {
        // Ensure the template belongs to the current designer
        if ($template->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $template->delete();

        return redirect()->route('designer.templates.index')
            ->with('success', 'Template berhasil dihapus.');
    }
}
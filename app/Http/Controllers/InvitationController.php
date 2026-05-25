<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationSection;
use App\Models\PageVisit;
use App\Models\Subscription;
use App\Models\Template;
use App\Services\TemplateMetadataService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function index()
    {
        $invitations = Invitation::where('user_id', Auth::id())
            ->with('template')
            ->latest()
            ->paginate(10);

        return view('invitations.index', compact('invitations'));
    }

    public function create()
    {
        $tplData = Cache::remember('templates.active.data', 3600, function () {
            return Template::where('is_active', true)->get()->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'category' => $t->category,
                'premium' => $t->is_premium,
                'color' => $t->preview_color ?? 'from-gray-300 to-gray-500',
                'sections' => app(TemplateMetadataService::class)->getSupportedSections($t),
            ])->values()->toArray();
        });
        return view('invitations.create', compact('tplData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'nullable|exists:templates,id',
            'bride_name' => 'required|string|max:255',
            'groom_name' => 'required|string|max:255',
            'wedding_date' => 'nullable|date',
            'wedding_time' => 'nullable|date_format:H:i',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
        ]);

        $template = null;
        if ($validated['template_id'] ?? false) {
            $template = Template::find($validated['template_id']);
            if ($template && $template->is_premium) {
                $subscription = Subscription::where('user_id', Auth::id())->where('status', 'active')->first();
                if (!$subscription || !in_array($subscription->plan, ['premium', 'exclusive'])) {
                    return back()->withErrors(['template_id' => 'Template PRO memerlukan langganan Premium']);
                }
            }
        }

        $validated['user_id'] = Auth::id();
        $validated['slug'] = $this->generateUniqueSlug($validated['groom_name'], $validated['bride_name']);
        $validated['status'] = 'draft';

        $invitation = Invitation::create($validated);

        if ($template) {
            $invitation->update(['template_version' => $template->version ?? '1.0.0']);
            app(TemplateMetadataService::class)->applyDefaults($invitation, $template);
        }

        $this->createDefaultSections($invitation, $template);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Undangan berhasil dibuat!',
                'redirect' => route('invitations.edit', $invitation),
            ]);
        }

        return redirect()->route('invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dibuat!');
    }

    public function edit(Invitation $invitation)
    {
        $this->authorizeView($invitation);
        $invitation->load(['sections', 'template']);
        $templates = Template::where('is_active', true)->get();
        return view('invitations.edit', compact('invitation', 'templates'));
    }

    public function update(Request $request, Invitation $invitation)
    {
        $this->authorizeView($invitation);

        $validated = $request->validate([
            'template_id' => 'nullable|exists:templates,id',
            'bride_name' => 'required|string|max:255',
            'groom_name' => 'required|string|max:255',
            'wedding_date' => 'nullable|date',
            'wedding_time' => 'nullable',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
            'quote_text' => 'nullable|string',
            'theme_color' => 'nullable|string|max:50',
            'font_family' => 'nullable|string|max:50',
            'background_pattern' => 'nullable|string|max:50',
            'music_url' => 'nullable|string|max:500',
            'status' => 'nullable|in:draft,published,archived',
            'show_countdown' => 'boolean',
            'countdown_color' => 'nullable|string|max:50',
            'maps_embed_url' => 'nullable|string|max:1000',
            'stories' => 'nullable|array',
            'stories.*.title' => 'nullable|string|max:255',
            'stories.*.date' => 'nullable|string|max:100',
            'stories.*.description' => 'nullable|string|max:5000',
            'rsvp_deadline' => 'nullable|date',
            'rsvp_message' => 'nullable|string|max:500',
            'rsvp_show_food_preference' => 'boolean',
            'rsvp_show_guest_count' => 'boolean',
            'wishes_title' => 'nullable|string|max:255',
            'wishes_moderation' => 'boolean',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:100',
            'bank_holder' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:1000',
            'copyright_text' => 'nullable|string|max:255',
            'footer_bg_color' => 'nullable|string|max:50',
            'groom_parents' => 'nullable|string|max:255',
            'bride_parents' => 'nullable|string|max:255',
        ]);

        $storyData = Arr::pull($validated, 'stories');
        $sectionsData = json_decode($request->input('sections', '{}'), true) ?? [];
        $invitation->update($validated);

        if ($storyData !== null) {
            $section = $invitation->sections()->where('section_key', 'story')->first();
            if ($section) {
                $section->update(['content' => ['stories' => $storyData]]);
            }
        }

        if (!empty($sectionsData)) {
            foreach ($sectionsData as $key => $data) {
                $updateData = [
                    'is_enabled' => $data['enabled'] ?? true,
                    'sort_order' => $data['order'] ?? 0,
                ];
                if (isset($data['layout']) && $data['layout']) {
                    $updateData['layout'] = $data['layout'];
                }
                $invitation->sections()
                    ->where('section_key', $key)
                    ->update($updateData);
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Undangan berhasil diperbarui!',
            ]);
        }

        return redirect()->route('invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil diperbarui!');
    }

    public function destroy(Invitation $invitation)
    {
        $this->authorizeView($invitation);
        $invitation->delete();

        return redirect()->route('invitations.index')
            ->with('success', 'Undangan berhasil dihapus!');
    }

    public function preview(Invitation $invitation)
    {
        $this->authorizeView($invitation);
        $invitation->load(['sections', 'template']);
        return view('invitations.preview', compact('invitation'));
    }

    public function publish(Request $request, Invitation $invitation)
    {
        $this->authorizeView($invitation);
        $invitation->update(['status' => 'published']);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Undangan berhasil dipublikasikan!',
            ]);
        }

        return redirect()->route('invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dipublikasikan!');
    }

    public function show(Invitation $invitation)
    {
        abort_if($invitation->status !== 'published', 404);

        $invitation->load([
            'sections' => fn($q) => $q->where('is_enabled', true)->orderBy('sort_order'),
            'template',
            'galleries' => fn($q) => $q->orderBy('sort_order'),
        ]);

        PageVisit::create([
            'invitation_id' => $invitation->id,
            'visitor_ip' => request()->ip(),
            'device_type' => $this->detectDevice(request()->userAgent()),
            'referrer' => request()->header('referer'),
        ]);

        return view('invitations.show', compact('invitation'));
    }

    private function detectDevice(?string $userAgent): string
    {
        if (!$userAgent) return 'desktop';
        if (preg_match('/Mobile|Android|iPhone|iPad|iPod/i', $userAgent)) return 'mobile';
        if (preg_match('/Tablet|iPad/i', $userAgent)) return 'tablet';
        return 'desktop';
    }

    public function uploadMedia(Request $request, Invitation $invitation, string $collection)
    {
        $this->authorizeView($invitation);

        $allowedCollections = ['cover', 'groom_photo', 'bride_photo', 'qris_image', 'music'];
        $videoCollections = ['video'];

        if (!in_array($collection, [...$allowedCollections, ...$videoCollections])) {
            return response()->json(['error' => 'Invalid collection.'], 400);
        }

        $rules = match (true) {
            in_array($collection, $videoCollections) => ['file' => 'required|file|mimes:mp4,webm,mov|max:51200'],
            $collection === 'music' => ['file' => 'required|file|mimes:mp3,wav,ogg,aac|max:20480'],
            default => ['file' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240'],
        };

        $validated = $request->validate($rules);

        $invitation->clearMediaCollection($collection);
        $media = $invitation->addMediaFromRequest('file')
            ->toMediaCollection($collection);

        return response()->json([
            'success' => true,
            'url' => $media->getUrl(),
            'thumb' => $media->getUrl('thumb') ?: $media->getUrl(),
        ]);
    }

    public function deleteMedia(Invitation $invitation, string $collection)
    {
        $this->authorizeView($invitation);

        $invitation->clearMediaCollection($collection);

        return response()->json(['success' => true]);
    }

    private function authorizeView(Invitation $invitation): void
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function generateUniqueSlug(string $groom, string $bride): string
    {
        $base = Str::slug($groom . '-' . $bride);
        $slug = $base;
        $counter = 1;

        while (Invitation::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function createDefaultSections(Invitation $invitation, ?Template $template = null): void
    {
        $configs = app(TemplateMetadataService::class)->getSectionConfigs($template);

        foreach ($configs as $i => $cfg) {
            $invitation->sections()->create([
                'section_key' => $cfg['key'],
                'is_enabled' => true,
                'sort_order' => $i,
                'layout' => $cfg['layout'],
                'animation' => $cfg['animation'],
                'content' => [],
            ]);
        }
    }

    public function switchTemplate(Request $request, Invitation $invitation)
    {
        $this->authorizeView($invitation);

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
        ]);

        $template = Template::findOrFail($validated['template_id']);

        if (!$template->is_active || $template->status !== 'approved') {
            return response()->json(['message' => 'Template tidak tersedia'], 422);
        }

        if ($template->is_premium) {
            $subscription = Subscription::where('user_id', Auth::id())->where('status', 'active')->first();
            if (!$subscription || !in_array($subscription->plan, ['premium', 'exclusive'])) {
                return response()->json(['message' => 'Template PRO memerlukan langganan Premium'], 422);
            }
        }

        $invitation->update(['template_id' => $template->id]);

        $targetConfigs = app(TemplateMetadataService::class)->getSectionConfigs($template);
        $targetKeys = array_column($targetConfigs, 'key');
        $targetLayoutMap = array_column($targetConfigs, 'layout', 'key');
        $targetAnimMap = array_column($targetConfigs, 'animation', 'key');
        $oldSectionKeys = $invitation->sections()->pluck('section_key')->toArray();

        $removedKeys = array_diff($oldSectionKeys, $targetKeys);
        $newKeys = array_diff($targetKeys, $oldSectionKeys);

        $invitation->sections()->whereIn('section_key', $removedKeys)->delete();

        foreach ($newKeys as $i => $key) {
            $invitation->sections()->create([
                'section_key' => $key,
                'is_enabled' => true,
                'sort_order' => $targetKeys ? array_search($key, $targetKeys) : $i,
                'layout' => $targetLayoutMap[$key] ?? 'default',
                'animation' => $targetAnimMap[$key] ?? 'fade-up',
                'content' => [],
            ]);
        }

        if ($template->theme_config) {
            app(TemplateMetadataService::class)->applyDefaults($invitation, $template);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Template berhasil diganti!',
            ]);
        }

        return redirect()->route('invitations.edit', $invitation)
            ->with('success', 'Template berhasil diganti!');
    }
}

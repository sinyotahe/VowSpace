<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationSection;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = Template::approved()->where('is_active', true)->with('creator');

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $sort = $request->get('sort', 'newest');
        $query->when($sort === 'popular', fn($q) => $q->withCount('invitations')->orderByDesc('invitations_count'))
              ->when($sort === 'newest', fn($q) => $q->latest());

        $templates = $query->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('templates.partials.grid', compact('templates'))->render(),
                'pagination' => $templates->links()->toHtml(),
            ]);
        }

        return view('templates.index', compact('templates'));
    }

    public function preview(Template $template)
    {
        abort_if(!$template->is_active || $template->status !== 'approved', 404);

        $related = Template::approved()->where('is_active', true)
            ->where('category', $template->category)
            ->where('id', '!=', $template->id)
            ->with('creator')
            ->take(4)
            ->get();

        return view('templates.preview', compact('template', 'related'));
    }

    public function demo(Template $template)
    {
        abort_if(!$template->is_active || $template->status !== 'approved', 404);

        $invitation = new Invitation();
        $invitation->groom_name = 'Budi';
        $invitation->bride_name = 'Anna';
        $invitation->wedding_date = now()->addMonths(3);
        $invitation->venue_name = 'Grand Hall Hotel';
        $invitation->venue_address = 'Jl. Merdeka No. 123, Jakarta';
        $invitation->theme_color = 'rose';
        $invitation->font_family = 'figtree';
        $invitation->slug = 'demo-invitation';
        $invitation->quote_text = '"Dan di antara tanda-tanda kekuasaan-Nya ialah dia menciptakan untukmu pasangan hidup dari jenismu sendiri..." (QS. Ar-Rum: 21)';

        $sectionConfigs = app(\App\Services\TemplateMetadataService::class)->getSectionConfigs($template);
        $sections = collect();
        foreach ($sectionConfigs as $i => $cfg) {
            $section = new InvitationSection();
            $section->section_key = $cfg['key'];
            $section->sort_order = $i;
            $section->is_enabled = true;
            $section->layout = $cfg['layout'];
            $section->animation = $cfg['animation'];
            $sections->push($section);
        }
        $invitation->setRelation('sections', $sections);

        return view('invitations.show', compact('invitation'));
    }
}

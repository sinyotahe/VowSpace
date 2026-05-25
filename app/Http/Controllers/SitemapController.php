<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $invitations = Invitation::where('status', 'published')
            ->whereNotNull('wedding_date')
            ->latest('wedding_date')
            ->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>';
        $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $content .= '<url>';
        $content .= '<loc>' . url('/') . '</loc>';
        $content .= '<changefreq>weekly</changefreq>';
        $content .= '<priority>1.0</priority>';
        $content .= '</url>';

        foreach ($invitations as $invitation) {
            $content .= '<url>';
            $content .= '<loc>' . route('invitations.show', $invitation->slug) . '</loc>';
            $content .= '<lastmod>' . $invitation->updated_at->format('Y-m-d') . '</lastmod>';
            $content .= '<changefreq>monthly</changefreq>';
            $content .= '<priority>0.8</priority>';
            $content .= '</url>';
        }

        $content .= '</urlset>';

        return Response::make($content, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Sitemap: " . url('sitemap.xml') . "\n";

        return Response::make($content, 200, ['Content-Type' => 'text/plain']);
    }
}

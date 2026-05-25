<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\PageVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function index(Invitation $invitation)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        $baseQuery = $invitation->pageVisits();

        $totalVisits = (clone $baseQuery)->count();
        $uniqueVisitors = (clone $baseQuery)
            ->distinct('visitor_ip')
            ->count('visitor_ip');

        $deviceStats = (clone $baseQuery)
            ->selectRaw("device_type, COUNT(*) as count")
            ->groupBy('device_type')
            ->pluck('count', 'device_type');

        $dailyVisits = (clone $baseQuery)
            ->where('visited_at', '>=', now()->subDays(30))
            ->selectRaw("DATE(visited_at) as date, COUNT(*) as count")
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        $trafficSources = (clone $baseQuery)
            ->selectRaw("COALESCE(NULLIF(referrer, ''), 'direct') as source, COUNT(*) as count")
            ->groupBy('source')
            ->pluck('count', 'source');

        return view('analytics.index', compact(
            'invitation',
            'totalVisits',
            'uniqueVisitors',
            'deviceStats',
            'dailyVisits',
            'trafficSources'
        ));
    }
}

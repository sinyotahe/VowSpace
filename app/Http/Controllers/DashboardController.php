<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use App\Models\PageVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $invitations = Invitation::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $invitationIds = Invitation::where('user_id', $user->id)->pluck('id');
        $totalInvitations = $invitationIds->count();

        $totalVisitors = PageVisit::whereIn('invitation_id', $invitationIds)->count();
        $totalRsvps = Rsvp::whereIn('invitation_id', $invitationIds)->count();
        $totalWishes = Wish::whereIn('invitation_id', $invitationIds)->count();

        return view('dashboard', compact(
            'invitations',
            'totalInvitations',
            'totalVisitors',
            'totalRsvps',
            'totalWishes'
        ));
    }
}

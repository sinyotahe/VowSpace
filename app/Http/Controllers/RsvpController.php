<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RsvpController extends Controller
{
    public function index(Invitation $invitation)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        $rsvps = Rsvp::where('invitation_id', $invitation->id)
            ->latest()
            ->paginate(20);

        $stats = $invitation->rsvps()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'attending' THEN 1 ELSE 0 END) as attending")
            ->selectRaw("SUM(CASE WHEN status = 'not_attending' THEN 1 ELSE 0 END) as not_attending")
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->first()
            ->toArray();

        return view('rsvps.index', compact('rsvps', 'invitation', 'stats'));
    }

    public function publicStore(Request $request, Invitation $invitation)
    {
        // Honeypot spam check
        if ($request->filled('website')) {
            return $request->wantsJson()
                ? response()->json(['success' => true, 'message' => 'RSVP berhasil dikirim!'])
                : back()->with('success', 'RSVP berhasil dikirim!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:attending,not_attending',
            'guest_count' => 'required|integer|min:1|max:10',
            'food_preference' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:500',
        ]);

        $validated['invitation_id'] = $invitation->id;
        $validated['responded_at'] = now();

        Rsvp::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'RSVP berhasil dikirim!']);
        }

        return back()->with('success', 'RSVP berhasil dikirim!');
    }

    public function updateStatus(Request $request, Invitation $invitation, Rsvp $rsvp)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($rsvp->invitation_id !== $invitation->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => 'required|in:attending,not_attending,pending',
        ]);

        $rsvp->update([
            'status' => $validated['status'],
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Status RSVP berhasil diperbarui!');
    }
}

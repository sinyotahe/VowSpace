<?php

namespace App\Http\Controllers;

use App\Models\Checkin;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckinController extends Controller
{
    public function index(Invitation $invitation)
    {
        $this->authorizeView($invitation);

        $checkins = Checkin::where('invitation_id', $invitation->id)
            ->latest('checked_in_at')
            ->paginate(20);

        $totalCheckins = Checkin::where('invitation_id', $invitation->id)->count();

        return view('checkins.index', compact('checkins', 'invitation', 'totalCheckins'));
    }

    public function publicForm(Invitation $invitation)
    {
        abort_if($invitation->status !== 'published', 404);

        return view('checkins.public', compact('invitation'));
    }

    public function store(Request $request, Invitation $invitation)
    {
        abort_if($invitation->status !== 'published', 404);

        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $existing = Checkin::where('invitation_id', $invitation->id)
            ->where('guest_name', $validated['guest_name'])
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Nama sudah melakukan check-in sebelumnya.',
                'errors' => ['guest_name' => ['Nama sudah tercatat.']],
            ], 422);
        }

        $validated['invitation_id'] = $invitation->id;
        $validated['checked_in_at'] = now();

        $checkin = Checkin::create($validated);

        return response()->json([
            'message' => "Terima kasih, {$checkin->guest_name}! Check-in berhasil.",
            'checkin' => $checkin,
        ]);
    }

    private function authorizeView(Invitation $invitation): void
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }
    }
}

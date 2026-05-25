<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishController extends Controller
{
    public function index(Invitation $invitation)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        $wishes = Wish::where('invitation_id', $invitation->id)
            ->latest()
            ->paginate(20);

        return view('wishes.index', compact('wishes', 'invitation'));
    }

    public function publicStore(Request $request, Invitation $invitation)
    {
        // Honeypot spam check
        if ($request->filled('website')) {
            return $request->wantsJson()
                ? response()->json(['success' => true, 'message' => 'Ucapan berhasil dikirim!'])
                : back()->with('success', 'Ucapan berhasil dikirim!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'emoji' => 'nullable|string|max:50',
        ]);

        $validated['invitation_id'] = $invitation->id;
        $validated['is_approved'] = false;

        $wish = Wish::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Ucapan berhasil dikirim!',
                'wish' => [
                    'name' => $wish->name,
                    'message' => $wish->message,
                    'emoji' => $wish->emoji,
                    'initial' => substr($wish->name, 0, 1),
                ],
            ]);
        }

        return back()->with('success', 'Ucapan berhasil dikirim!');
    }

    public function publicList(Invitation $invitation)
    {
        $wishes = Wish::where('invitation_id', $invitation->id)
            ->where('is_approved', true)
            ->latest()
            ->paginate(10);

        return response()->json($wishes);
    }

    public function store(Request $request, Invitation $invitation)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'emoji' => 'nullable|string|max:50',
        ]);

        $validated['invitation_id'] = $invitation->id;

        Wish::create($validated);

        return back()->with('success', 'Ucapan berhasil dikirim!');
    }

    public function approve(Invitation $invitation, Wish $wish)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($wish->invitation_id !== $invitation->id) {
            abort(404);
        }

        $wish->update(['is_approved' => !$wish->is_approved]);

        return back()->with('success', 'Status ucapan diperbarui!');
    }

    public function destroy(Invitation $invitation, Wish $wish)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($wish->invitation_id !== $invitation->id) {
            abort(404);
        }

        $wish->delete();

        return back()->with('success', 'Ucapan berhasil dihapus!');
    }
}

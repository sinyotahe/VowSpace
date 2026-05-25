<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    public function index(Invitation $invitation)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        $galleries = Gallery::where('invitation_id', $invitation->id)
            ->orderBy('sort_order')
            ->get();

        return view('galleries.index', compact('galleries', 'invitation'));
    }

    public function store(Request $request, Invitation $invitation)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $maxOrder = Gallery::where('invitation_id', $invitation->id)->max('sort_order') ?? 0;

        foreach ($request->file('files') as $file) {
            $path = $file->store('galleries/' . $invitation->id, 'public');

            Gallery::create([
                'invitation_id' => $invitation->id,
                'type' => 'photo',
                'path' => $path,
                'sort_order' => ++$maxOrder,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Foto berhasil diupload!']);
    }

    public function destroy(Invitation $invitation, Gallery $gallery)
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($gallery->invitation_id !== $invitation->id) {
            abort(404);
        }

        \Illuminate\Support\Facades\Storage::disk('public')->delete($gallery->path);

        if ($gallery->thumbnail_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($gallery->thumbnail_path);
        }

        $gallery->delete();

        return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus!']);
    }
}

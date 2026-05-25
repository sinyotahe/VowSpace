<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Payment;
use App\Models\Template;
use App\Models\PageVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_invitations' => Invitation::count(),
            'published_invitations' => Invitation::where('status', 'published')->count(),
            'total_payments' => Payment::count(),
            'revenue' => Payment::where('status', 'paid')->sum('amount'),
            'total_visits' => PageVisit::count(),
        ];

        $recent_users = User::latest()->take(5)->get();
        $recent_invitations = Invitation::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_invitations'));
    }

    public function users()
    {
        $users = User::withCount('invitations')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa mengubah status admin sendiri.');
        }

        $newRole = $user->isAdmin() ? User::ROLE_USER : User::ROLE_ADMIN;
        $user->update(['role' => $newRole, 'is_admin' => $user->isAdmin() ? false : true]);

        return back()->with('success', 'Status admin berhasil diubah.');
    }

    public function toggleDesigner(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa mengubah status designer sendiri.');
        }

        $newRole = $user->isDesigner() ? User::ROLE_USER : User::ROLE_DESIGNER;
        $user->update(['role' => $newRole]);

        return back()->with('success', 'Status designer berhasil diubah.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->invitations()->delete();
        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

    public function invitations()
    {
        $invitations = Invitation::with('user', 'template')
            ->withCount('pageVisits')
            ->latest()
            ->paginate(20);

        return view('admin.invitations', compact('invitations'));
    }

    public function invitationShow(Invitation $invitation)
    {
        $invitation->load(['sections', 'template', 'user', 'galleries', 'guests']);
        return view('admin.invitation-show', compact('invitation'));
    }

    // Template review

    public function templates()
    {
        $templates = Template::with('creator')->latest()->paginate(20);
        return view('admin.templates', compact('templates'));
    }

    public function approveTemplate(Template $template)
    {
        $template->update(['status' => 'approved', 'is_active' => true]);
        return back()->with('success', 'Template berhasil disetujui.');
    }

    public function rejectTemplate(Request $request, Template $template)
    {
        $validated = $request->validate(['rejection_reason' => 'nullable|string|max:500']);
        $template->update([
            'status' => 'rejected',
            'is_active' => false,
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);
        return back()->with('success', 'Template ditolak.');
    }
}

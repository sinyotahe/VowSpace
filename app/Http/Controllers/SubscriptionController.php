<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function plans()
    {
        $currentPlan = Subscription::where('user_id', Auth::id())
            ->where('status', 'active')
            ->first();

        return view('subscription.plans', compact('currentPlan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'plan' => 'required|in:basic,premium,exclusive',
        ]);

        $subscription = Subscription::updateOrCreate(
            ['user_id' => Auth::id(), 'status' => 'active'],
            [
                'plan' => $validated['plan'],
                'started_at' => now(),
                'expires_at' => now()->addMonth(),
            ]
        );

        return redirect()->route('subscription.plans')
            ->with('success', "Langganan {$validated['plan']} berhasil diaktifkan!");
    }
}

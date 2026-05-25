<?php

namespace App\Http\Controllers\Designer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\RevenueSharingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DesignerController extends Controller
{
    public function __construct(
        protected RevenueSharingService $revenueSharingService,
    ) {}

    public function dashboard()
    {
        $user = auth()->user();
        
        try {
            $earningsSummary = $this->revenueSharingService->getDesignerEarningsSummary($user);
        } catch (\Exception $e) {
            // Fallback data in case of any error
            $earningsSummary = [
                'total_earnings' => 0.00,
                'available_balance' => 0.00,
                'pending_payouts' => 0.00,
                'template_sales_count' => 0,
                'recent_sales' => collect(),
            ];
            
            // Optionally log the error
            \Log::warning('Error in DesignerController::dashboard: '.$e->getMessage());
        }

        return view('designer.dashboard', compact('user', 'earningsSummary'));
    }

    public function earnings()
    {
        $user = auth()->user();
        
        try {
            $earningsSummary = $this->revenueSharingService->getDesignerEarningsSummary($user);
        } catch (\Exception $e) {
            // Fallback data in case of any error
            $earningsSummary = [
                'total_earnings' => 0.00,
                'available_balance' => 0.00,
                'pending_payouts' => 0.00,
                'template_sales_count' => 0,
                'recent_sales' => collect(),
            ];
            
            // Optionally log the error
            \Log::warning('Error in DesignerController::earnings: '.$e->getMessage());
        }

        return view('designer.earnings', compact('user', 'earningsSummary'));
    }

    public function requestPayout(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'required|in:bank,ewallet',
            'details' => 'sometimes|array',
        ]);

        $user = auth()->user();

        if ($this->revenueSharingService->processPayoutRequest($user, $request->amount, $request->method, $request->details)) {
            return redirect()->route('designer.earnings')->with('success', 'Payout request submitted successfully.');
        } else {
            return redirect()->route('designer.earnings')->with('error', 'Insufficient balance for this payout request.');
        }
    }
}
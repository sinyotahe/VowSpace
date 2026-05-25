<?php

namespace App\Services;

use App\Models\Template;
use App\Models\TemplateSale;
use App\Models\User;
use App\Models\Invitation;

class RevenueSharingService
{
    const PLATFORM_COMMISSION_RATE = 0.30; // 30%

    /**
     * Record a template usage and calculate revenue sharing
     */
    public function recordTemplateUsage(Template $template, ?Invitation $invitation = null): ?TemplateSale
    {
        // Check if revenue sharing is enabled for this template
        if (!$template->revenue_sharing_enabled) {
            return null;
        }

        $saleAmount = $template->price > 0 ? $template->price : 0.00; // For premium templates
        // For free templates with usage-based revenue, we might have different logic
        // For now, we'll focus on premium template sales

        if ($saleAmount <= 0) {
            return null; // No revenue to share
        }

        $platformFee = $saleAmount * self::PLATFORM_COMMISSION_RATE;
        $sellerEarnings = $saleAmount - $platformFee;

        // Create the template sale record
        $templateSale = TemplateSale::create([
            'template_id' => $template->id,
            'seller_id' => $template->user_id,
            'buyer_id' => $invitation ? $invitation->user_id : null,
            'invitation_id' => $invitation ? $invitation->id : null,
            'sale_amount' => $saleAmount,
            'platform_fee' => $platformFee,
            'seller_earnings' => $sellerEarnings,
            'status' => 'completed',
        ]);

        // Update designer's balance
        $template->creator->addEarnings($sellerEarnings);

        return $templateSale;
    }

    /**
     * Process a payout request
     */
    public function processPayoutRequest(User $designer, float $amount, string $method, array $details = []): bool
    {
        // Check if designer has sufficient balance
        if ($designer->getAvailableBalance() < $amount) {
            return false;
        }

        // Create payout record
        $payout = $designer->payouts()->create([
            'amount' => $amount,
            'status' => 'pending',
            'method' => $method,
            'details' => $details,
        ]);

        // Deduct from designer balance (will be added back when completed)
        $designer->deductBalance($amount);

        // TODO: Process actual payment via payment gateway
        // For now, we'll simulate completion
        // In a real implementation, this would be queued and processed asynchronously

        // Simulate successful processing
        $payout->update([
            'status' => 'completed',
            'processed_at' => now(),
        ]);

        return true;
    }

    /**
     * Get earnings summary for a designer
     */
    public function getDesignerEarningsSummary(User $designer): array
    {
        $templateSales = $designer->templateSales()
            ->with(['template', 'buyer'])
            ->where('status', 'completed')
            ->latest()
            ->get();

        $totalEarnings = $templateSales->sum('seller_earnings');
        $pendingPayouts = $designer->payouts()
            ->where('status', 'pending')
            ->sum('amount');
        $availableBalance = $designer->getAvailableBalance();

        return [
            'total_earnings' => $totalEarnings,
            'available_balance' => $availableBalance,
            'pending_payouts' => $pendingPayouts,
            'template_sales_count' => $templateSales->count(),
            'recent_sales' => $templateSales->take(5)->sortByDesc('created_at'),
        ];
    }
}
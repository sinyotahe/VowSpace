<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');
    }

    public function checkout(Request $request, string $plan)
    {
        $validPlans = ['premium', 'exclusive'];
        if (!in_array($plan, $validPlans)) {
            return back()->withErrors(['plan' => 'Paket tidak valid']);
        }

        $prices = ['premium' => 49000, 'exclusive' => 149000];
        $amount = $prices[$plan];

        // Create/update subscription as pending
        $subscription = Subscription::updateOrCreate(
            ['user_id' => Auth::id(), 'status' => 'pending'],
            [
                'plan' => $plan,
                'started_at' => now(),
                'expires_at' => now()->addMonth(),
            ]
        );

        // Create pending payment
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'subscription_id' => $subscription->id,
            'amount' => $amount,
            'method' => 'midtrans',
            'status' => 'pending',
        ]);

        $orderId = 'VOW-' . $payment->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
            'item_details' => [
                [
                    'id' => $plan,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Langganan ' . ucfirst($plan) . ' - VowSpace',
                ],
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $payment->update(['notes' => $orderId]);

            return view('subscription.checkout', compact('snapToken', 'plan'));
        } catch (\Exception $e) {
            Log::error('Midtrans checkout error: ' . $e->getMessage());
            return back()->withErrors(['midtrans' => 'Gagal terhubung ke payment gateway. Silakan coba lagi.']);
        }
    }

    public function notification(Request $request)
    {
        try {
            $notif = new \Midtrans\Notification();

            $transactionStatus = $notif->transaction_status;
            $orderId = $notif->order_id;
            $fraudStatus = $notif->fraud_status;

            // Extract payment ID from order ID: VOW-{id}-{timestamp}
            $parts = explode('-', $orderId);
            if (count($parts) < 3 || $parts[0] !== 'VOW') {
                return response('Invalid order ID', 400);
            }
            $paymentId = $parts[1];

            $payment = Payment::find($paymentId);
            if (!$payment) {
                return response('Payment not found', 404);
            }

            $subscription = $payment->subscription;

            if ($transactionStatus === 'settlement' || $transactionStatus === 'capture') {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'method' => $notif->payment_type ?? 'midtrans',
                ]);

                if ($subscription) {
                    $subscription->update([
                        'status' => 'active',
                        'started_at' => now(),
                        'expires_at' => now()->addMonth(),
                    ]);
                }
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
                $payment->update(['status' => 'failed']);

                if ($subscription) {
                    $subscription->update(['status' => 'cancelled']);
                }
            } elseif ($transactionStatus === 'pending') {
                $payment->update(['status' => 'pending']);
            }

            return response('OK', 200);
        } catch (\Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response('Error', 500);
        }
    }

    public function finish(Request $request)
    {
        $orderId = $request->order_id;
        $parts = explode('-', $orderId);
        if (count($parts) >= 3 && $parts[0] === 'VOW') {
            $payment = Payment::find($parts[1]);
            if ($payment && $payment->status === 'paid') {
                return redirect()->route('subscription.plans')
                    ->with('success', 'Pembayaran berhasil! Langganan ' . ucfirst($payment->subscription?->plan ?? 'Unknown') . ' aktif.');
            }
        }

        return redirect()->route('payments.index')
            ->with('success', 'Pembayaran sedang diproses. Kami akan mengirimkan konfirmasi.');
    }

    public function unfinish(Request $request)
    {
        return redirect()->route('subscription.plans')
            ->with('error', 'Pembayaran belum selesai. Silakan coba lagi.');
    }

    public function error(Request $request)
    {
        return redirect()->route('subscription.plans')
            ->with('error', 'Pembayaran gagal. Silakan coba lagi.');
    }
}

<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'subscription_id', 'amount',
    'method', 'status', 'proof_image',
    'notes', 'paid_at',
])]
class Payment extends \Illuminate\Database\Eloquent\Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory, BelongsToTenant;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}

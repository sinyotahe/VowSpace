<?php

namespace App\Models;

use Database\Factories\TemplateSaleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateSale extends Model
{
    /** @use HasFactory<TemplateSaleFactory> */
    use HasFactory;

    protected $fillable = [
        'template_id',
        'seller_id',
        'buyer_id',
        'invitation_id',
        'sale_amount',
        'platform_fee',
        'seller_earnings',
        'status',
    ];

    protected $casts = [
        'sale_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'seller_earnings' => 'decimal:2',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}

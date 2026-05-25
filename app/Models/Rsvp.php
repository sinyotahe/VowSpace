<?php

namespace App\Models;

use Database\Factories\RsvpFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'invitation_id', 'guest_id', 'name', 'phone',
    'status', 'guest_count', 'food_preference',
    'message', 'responded_at',
])]
class Rsvp extends \Illuminate\Database\Eloquent\Model
{
    /** @use HasFactory<RsvpFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
            'responded_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}

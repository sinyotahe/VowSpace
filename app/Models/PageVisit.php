<?php

namespace App\Models;

use Database\Factories\PageVisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'invitation_id', 'visitor_ip', 'user_agent',
    'device_type', 'referrer', 'visited_at',
])]
class PageVisit extends \Illuminate\Database\Eloquent\Model
{
    /** @use HasFactory<PageVisitFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}

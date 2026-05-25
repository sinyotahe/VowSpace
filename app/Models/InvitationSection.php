<?php

namespace App\Models;

use Database\Factories\InvitationSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'invitation_id', 'section_key', 'layout', 'animation',
    'is_enabled', 'sort_order', 'content',
])]
class InvitationSection extends \Illuminate\Database\Eloquent\Model
{
    /** @use HasFactory<InvitationSectionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'sort_order' => 'integer',
            'content' => 'json',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}

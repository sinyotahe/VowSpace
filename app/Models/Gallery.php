<?php

namespace App\Models;

use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'invitation_id', 'type', 'path',
    'thumbnail_path', 'caption', 'sort_order',
])]
class Gallery extends \Illuminate\Database\Eloquent\Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function getUrl(): string
    {
        return $this->path ? Storage::disk('public')->url($this->path) : '';
    }

    public function getThumbUrl(): string
    {
        if ($this->thumbnail_path) {
            return Storage::disk('public')->url($this->thumbnail_path);
        }
        return $this->getUrl();
    }
}

<?php

namespace App\Models;

use Database\Factories\TemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Fillable([
    'name', 'slug', 'category', 'preview_color', 'description',
    'is_premium', 'is_active', 'features',
    'user_id', 'status', 'thumbnail', 'design_assets', 'theme_config',
    'price', 'revenue_sharing_enabled',
    'version', 'changelog', 'rejection_reason',
])]
class Template extends \Illuminate\Database\Eloquent\Model implements HasMedia
{
    /** @use HasFactory<TemplateFactory> */
    use HasFactory, InteractsWithMedia;

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'decimal:2',
            'revenue_sharing_enabled' => 'boolean',
            'features' => 'json',
            'design_assets' => 'json',
            'theme_config' => 'json',
        ];
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByDesigner($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnail')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));

        $this->addMediaCollection('preview')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10);

        $this->addMediaConversion('optimized')
            ->width(1200)
            ->sharpen(5);
    }

    public function getThumbnailUrl(): string
    {
        return $this->getFirstMediaUrl('thumbnail') ?: '';
    }

    public function getThumbnailThumbUrl(): string
    {
        return $this->getFirstMediaUrl('thumbnail', 'thumb') ?: $this->getThumbnailUrl();
    }

    public function getPreviewUrl(): string
    {
        return $this->getFirstMediaUrl('preview') ?: '';
    }

    public function templateSales()
    {
        return $this->hasMany(TemplateSale::class);
    }

    public function bumpVersion(string $type = 'minor'): string
    {
        $parts = explode('.', $this->version ?? '1.0.0');
        $major = (int)($parts[0] ?? 1);
        $minor = (int)($parts[1] ?? 0);
        $patch = (int)($parts[2] ?? 0);

        match ($type) {
            'major' => [$major++, $minor = 0, $patch = 0],
            'minor' => [$minor++, $patch = 0],
            default => [$patch++],
        };

        $this->version = "{$major}.{$minor}.{$patch}";
        return $this->version;
    }

    protected static function booted(): void
    {
        static::creating(function (Template $template) {
            if (!$template->version) {
                $template->version = '1.0.0';
            }
        });

        static::deleting(function (Template $template) {
            if ($template->isForceDeleting()) {
                $template->clearMediaCollection('thumbnail');
                $template->clearMediaCollection('preview');
            }
        });
    }
}

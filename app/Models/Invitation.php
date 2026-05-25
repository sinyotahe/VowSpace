<?php

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Database\Factories\InvitationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Fillable([
    'user_id', 'template_id', 'slug',
    'bride_name', 'groom_name',
    'wedding_date', 'wedding_time',
    'venue_name', 'venue_address',
    'quote_text', 'status',
    'theme_color', 'font_family',
    'music_url', 'template_version', 'custom_domain',
    'domain_verified_at',
    'show_countdown', 'countdown_color',
    'maps_embed_url',
    'rsvp_deadline', 'rsvp_message', 'rsvp_show_food_preference', 'rsvp_show_guest_count',
    'wishes_title', 'wishes_moderation',
    'bank_name', 'bank_account', 'bank_holder',
    'footer_text', 'copyright_text', 'footer_bg_color',
    'groom_parents', 'bride_parents',
])]
class Invitation extends \Illuminate\Database\Eloquent\Model implements HasMedia
{
    /** @use HasFactory<InvitationFactory> */
    use HasFactory, SoftDeletes, InteractsWithMedia, BelongsToTenant;

    protected function casts(): array
    {
        return [
            'wedding_date' => 'date:Y-m-d',
            'wedding_time' => 'datetime:H:i',
            'domain_verified_at' => 'datetime',
            'show_countdown' => 'boolean',
            'rsvp_show_food_preference' => 'boolean',
            'rsvp_show_guest_count' => 'boolean',
            'wishes_moderation' => 'boolean',
            'rsvp_deadline' => 'date:Y-m-d',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));

        $this->addMediaCollection('groom_photo')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));

        $this->addMediaCollection('bride_photo')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));

        $this->addMediaCollection('qris_image')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));

        $this->addMediaCollection('video')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'));

        $this->addMediaCollection('music')
            ->singleFile()
            ->useDisk(config('media-library.disk_name'))
            ->acceptsMimeTypes(['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/aac']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10)
            ->nonQueued();

        $this->addMediaConversion('optimized')
            ->width(1200)
            ->sharpen(5)
            ->nonQueued();
    }

    public function getCoverUrl(): string
    {
        return $this->getFirstMediaUrl('cover') ?: '';
    }

    public function getCoverThumbUrl(): string
    {
        return $this->getFirstMediaUrl('cover', 'thumb') ?: $this->getCoverUrl();
    }

    public function getGroomPhotoUrl(): string
    {
        return $this->getFirstMediaUrl('groom_photo') ?: '';
    }

    public function getGroomPhotoThumbUrl(): string
    {
        return $this->getFirstMediaUrl('groom_photo', 'thumb') ?: $this->getGroomPhotoUrl();
    }

    public function getBridePhotoUrl(): string
    {
        return $this->getFirstMediaUrl('bride_photo') ?: '';
    }

    public function getBridePhotoThumbUrl(): string
    {
        return $this->getFirstMediaUrl('bride_photo', 'thumb') ?: $this->getBridePhotoUrl();
    }

    public function getQrisUrl(): string
    {
        return $this->getFirstMediaUrl('qris_image') ?: '';
    }

    public function getVideoUrl(): string
    {
        return $this->getFirstMediaUrl('video') ?: '';
    }

    public function getMusicUrl(): string
    {
        return $this->getFirstMediaUrl('music') ?: '';
    }

    protected static function booted(): void
    {
        static::deleting(function (Invitation $invitation) {
            if ($invitation->isForceDeleting()) {
                $invitation->clearMediaCollection('cover');
                $invitation->clearMediaCollection('groom_photo');
                $invitation->clearMediaCollection('bride_photo');
                $invitation->clearMediaCollection('qris_image');
                $invitation->clearMediaCollection('video');
                $invitation->clearMediaCollection('music');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(InvitationSection::class);
    }

    public function pageVisits(): HasMany
    {
        return $this->hasMany(PageVisit::class);
    }

    public function checkins(): HasMany
    {
        return $this->hasMany(Checkin::class);
    }
}

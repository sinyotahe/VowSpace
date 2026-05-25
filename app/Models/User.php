<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'subdomain', 'is_admin', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';
    const ROLE_DESIGNER = 'designer';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'payout_details' => 'json',
            'balance' => 'decimal:2',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDesigner(): bool
    {
        return $this->role === self::ROLE_DESIGNER;
    }

    public function isRegular(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function templates()
    {
        return $this->hasMany(Template::class, 'user_id');
    }

    public function templateSales()
    {
        return $this->hasMany(TemplateSale::class, 'seller_id');
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    /**
     * Add earnings to user's balance
     */
    public function addEarnings(float $amount): void
    {
        $this->increment('balance', $amount);
    }

    /**
     * Deduct from user's balance (for payouts)
     */
    public function deductBalance(float $amount): void
    {
        $this->decrement('balance', $amount);
    }

    /**
     * Get available balance for payout
     */
    public function getAvailableBalance(): float
    {
        return $this->balance;
    }

    public static function generateUniqueSubdomain(string $name): string
    {
        $base = Str::slug($name);
        $subdomain = $base;

        $counter = 1;
        while (static::where('subdomain', $subdomain)->exists()) {
            $subdomain = $base . $counter;
            $counter++;
        }

        return $subdomain;
    }
}

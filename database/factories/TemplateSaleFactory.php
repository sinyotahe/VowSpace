<?php

namespace Database\Factories;

use App\Models\Template;
use App\Models\TemplateSale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TemplateSaleFactory extends Factory
{
    protected $model = TemplateSale::class;

    public function definition(): array
    {
        $saleAmount = fake()->randomFloat(2, 50000, 200000);
        $platformFee = $saleAmount * 0.30;
        $sellerEarnings = $saleAmount - $platformFee;

        return [
            'template_id' => Template::factory(),
            'seller_id' => User::factory(),
            'buyer_id' => User::factory(),
            'invitation_id' => null,
            'sale_amount' => $saleAmount,
            'platform_fee' => $platformFee,
            'seller_earnings' => $sellerEarnings,
            'status' => 'completed',
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function refunded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'refunded',
        ]);
    }
}

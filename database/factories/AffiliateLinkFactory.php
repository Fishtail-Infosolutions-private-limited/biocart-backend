<?php

namespace Database\Factories;

use App\Models\AffiliateLink;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AffiliateLink>
 */
class AffiliateLinkFactory extends Factory
{
    protected $model = AffiliateLink::class;

    public function definition(): array
    {
        $stores = ['Amazon', 'Walmart', 'Daraz', 'Best Buy', 'Target', 'Etsy'];
        return [
            'product_id' => Product::inRandomOrder()->first()->id ?? 1,
            'store_name' => $this->faker->randomElement($stores),
            'store_logo' => $this->faker->optional()->imageUrl(),
            'affiliate_url' => $this->faker->url(),
            'is_primary' => false,
            'clicks_count' => 0,
        ];
    }
}

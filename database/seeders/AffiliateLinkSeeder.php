<?php

namespace Database\Seeders;

use App\Models\AffiliateLink;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AffiliateLinkSeeder extends Seeder
{
    public function run(): void
    {
        // Get all products
        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('No products found. Skipping affiliate links.');
            return;
        }

        $stores = ['Amazon', 'Walmart', 'Daraz', 'Best Buy', 'Target', 'Etsy'];
        $domains = ['amazon.com', 'walmart.com', 'daraz.com', 'bestbuy.com', 'target.com', 'etsy.com'];

        foreach ($products as $product) {
            // Pick 2 random stores for each product
            $selectedStores = collect($stores)->random(2);

            foreach ($selectedStores as $index => $store) {
                $isPrimary = ($index === 0); // first store becomes primary

                AffiliateLink::create([
                    'product_id' => $product->id,
                    'store_name' => $store,
                    'store_logo' => null, // or use a placeholder
                    'affiliate_url' => $this->generateAffiliateUrl($store, $product),
                    'is_primary' => $isPrimary,
                    'clicks_count' => rand(0, 100), // random initial clicks
                ]);
            }
        }

        $this->command->info('Affiliate links seeded successfully.');
    }

    private function generateAffiliateUrl($store, $product): string
    {
        // Generate a realistic affiliate URL based on store and product
        $domains = [
            'Amazon' => 'https://www.amazon.com/dp/',
            'Walmart' => 'https://www.walmart.com/ip/',
            'Daraz' => 'https://www.daraz.com/products/',
            'Best Buy' => 'https://www.bestbuy.com/site/',
            'Target' => 'https://www.target.com/p/',
            'Etsy' => 'https://www.etsy.com/listing/',
        ];

        $base = $domains[$store] ?? 'https://example.com/';

        $productSlug = strtolower(str_replace(' ', '-', $product->title));
        $productId = $product->id;

        return $base . $productSlug . '-' . $productId . '/?ref=affiliate';
    }
}

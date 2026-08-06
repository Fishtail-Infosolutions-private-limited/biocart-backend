<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        // Get the test influencer (created in RoleSeeder)
        $influencer = User::where('email', 'influencer@example.com')->first();

        if (!$influencer) {
            // Fallback: use any influencer
            $influencer = User::whereHas('roles', function ($q) {
                $q->where('name', 'influencer');
            })->first();

            if (!$influencer) {
                $this->command->warn('No influencer found. Skipping collections.');
                return;
            }
        }

        // Get products belonging to this influencer (or all products)
        $products = Product::where('influencer_id', $influencer->id)->get();

        if ($products->isEmpty()) {
            $this->command->warn('No products found for influencer. Creating collections without products.');
            // Still create collections but with no products
            $products = collect();
        }

        // Define collections
        $collectionsData = [
            [
                'name' => 'My Camera Setup',
                'description' => 'All the gear I use for photography and videography.',
            ],
            [
                'name' => 'Gym Essentials',
                'description' => 'Must-have items for your workout routine.',
            ],
            [
                'name' => 'Travel Gear',
                'description' => 'Everything you need for your next adventure.',
            ],
            [
                'name' => 'Tech Favorites',
                'description' => 'My top tech gadgets and accessories.',
            ],
        ];

        foreach ($collectionsData as $index => $data) {
            $collection = Collection::create([
                'influencer_id' => $influencer->id,
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . uniqid(),
                'description' => $data['description'],
                'display_order' => $index,
                'is_active' => true,
            ]);

            // Attach 2-4 random products to each collection
            if ($products->isNotEmpty()) {
                $randomProducts = $products->random(min(4, $products->count()));

                $pivotData = [];
                $order = 0;
                foreach ($randomProducts as $product) {
                    $pivotData[$product->id] = ['display_order' => $order++];
                }
                $collection->products()->attach($pivotData);
            }
        }

        $this->command->info('Collections seeded successfully.');
    }
}

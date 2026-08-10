<?php
// database/seeders/BannerSeeder.php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run()
    {
        Banner::create([
            'title' => 'Welcome to BioCart',
            'image_url' => 'https://via.placeholder.com/1200x400/4F46E5/FFFFFF?text=BioCart+Homepage',
            'link_url' => '/about',
            'position' => 'homepage',
            'display_order' => 0,
            'is_active' => true,
            'starts_at' => now(),
            'ends_at' => now()->addMonths(6),
        ]);

        Banner::create([
            'title' => 'Featured Influencers',
            'image_url' => 'https://via.placeholder.com/1200x400/EC4899/FFFFFF?text=Top+Influencers',
            'link_url' => '/influencers',
            'position' => 'homepage',
            'display_order' => 1,
            'is_active' => true,
            'starts_at' => now(),
            'ends_at' => null,
        ]);
    }
}

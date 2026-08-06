<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(3);
        return [
            'influencer_id' => User::whereHas('roles', function ($q) {
                $q->where('name', 'influencer');
            })->inRandomOrder()->first()->id ?? 1,
            'category_id' => Category::inRandomOrder()->first()->id ?? null,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . uniqid(),
            'short_description' => $this->faker->paragraph(1),
            'full_description' => $this->faker->paragraph(3),
            'review' => $this->faker->paragraph(2),
            'images' => [
                $this->faker->imageUrl(),
                $this->faker->optional()->imageUrl(),
            ],
            'price' => $this->faker->randomFloat(2, 10, 500),
            'discount_price' => $this->faker->optional(0.3)->randomFloat(2, 5, 400),
            'coupon_code' => $this->faker->optional()->bothify('SAVE##?'),
            'display_order' => 0,
            'is_featured' => $this->faker->boolean(20),
            'is_trending' => $this->faker->boolean(15),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}

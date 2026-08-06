<?php

namespace Database\Factories;

use App\Models\Collection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Collection>
 */
class CollectionFactory extends Factory
{
    protected $model = Collection::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);
        return [
            'influencer_id' => User::whereHas('roles', function ($q) {
                $q->where('name', 'influencer');
            })->inRandomOrder()->first()->id ?? 1,
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . uniqid(),
            'description' => $this->faker->sentence(),
            'display_order' => 0,
            'is_active' => $this->faker->boolean(80),
        ];
    }
}

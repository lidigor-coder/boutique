<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $title = ucfirst(fake()->words(3, true));
        $price = fake()->randomFloat(2, 25, 250);
        // У 30% товаров будет старая цена (скидка)
        $oldPrice = fake()->boolean(30) ? $price + fake()->randomFloat(2, 10, 50) : null;

        return [
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'season_id' => Season::inRandomOrder()->first()?->id ?? Season::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'description' => fake()->paragraph(),
            'price' => $price,
            'old_price' => $oldPrice,
            'is_bestseller' => fake()->boolean(25), // 25% товаров станут хитами
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Season;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаем тестового пользователя
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. Создаем категории из макета
        $categories = ['Top', 'Bottom', 'Dress', 'Set', 'Knit', 'Outer'];
        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        // 3. Создаем сезоны из макета
        $seasons = ['Spring', 'Summer', 'Winter'];
        foreach ($seasons as $season) {
            Season::create([
                'name' => $season,
                'slug' => Str::slug($season),
            ]);
        }

        // 4. Создаем подборки (Collections)
        $collections = Collection::factory(4)->create();

        // 5. Создаем 30 товаров и для каждого генерируем размеры
        Product::factory(30)->create()->each(function (Product $product) use ($collections) {
            // Привязываем товар к 1-2 случайным подборкам
            $product->collections()->attach(
                $collections->random(rand(1, 2))->pluck('id')->toArray()
            );

            // Генерируем вариации без дублей по размеру и цвету
            $color = fake()->safeColorName();
            foreach (['S', 'M', 'L'] as $size) {
                ProductVariant::factory()->create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'color' => $color,
                ]);
            }
        });
    }
}

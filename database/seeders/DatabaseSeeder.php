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
        // 1. Тестовый пользователь
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);


        // 2. Категории из макета
        $categories = ['Top', 'Bottom', 'Dress', 'Set', 'Knit', 'Outer'];
        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        // 3. Сезоны из макета
        $seasons = ['Spring', 'Summer', 'Winter'];
        foreach ($seasons as $season) {
            Season::create([
                'name' => $season,
                'slug' => Str::slug($season),
            ]);
        }

        // 4. Подборки (Collections)
        $collections = Collection::factory(4)->create();

        // Подборка минималистичных фото одежды для витрины
        $sampleImages = [
            '/images/look-1.jpg',
            '/images/look-2.jpg',
            '/images/look-3.jpg',
            '/images/look-4.jpg',
            '/images/look-5.jpg',
            '/images/look-6.jpg',
        ];

        // 5. Создаем 30 товаров с фото и размерами
        Product::factory(30)->create()->each(function (Product $product) use ($collections, $sampleImages) {
            // Привязываем к 1-2 подборкам
            $product->collections()->attach(
                $collections->random(rand(1, 2))->pluck('id')->toArray()
            );

            // Добавляем главное фото товара
            $product->images()->create([
                'path' => fake()->randomElement($sampleImages),
                'is_main' => true,
                'sort_order' => 0,
            ]);

            // Генерируем вариации размеров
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

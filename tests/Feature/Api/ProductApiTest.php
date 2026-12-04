<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_paginated_products_list(): void
    {
        $category = Category::factory()->create();
        Product::factory(15)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonCount(10, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'slug', 'price', 'main_image', 'category'],
                ],
                'links',
                'meta' => ['current_page', 'last_page', 'total'],
            ]);
    }

    public function test_api_returns_single_product_with_variants(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        ProductVariant::factory()->create(['product_id' => $product->id, 'size' => 'M']);

        $response = $this->getJson("/api/v1/products/{$product->slug}");

        $response->assertStatus(200)
            ->assertJsonPath('data.slug', $product->slug)
            ->assertJsonCount(1, 'data.variants');
    }
}

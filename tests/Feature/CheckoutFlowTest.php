<?php

namespace Tests\Feature;

use App\Events\OrderCreated;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_can_be_filtered_by_category(): void
    {
        $topCategory = Category::factory()->create(['name' => 'Top', 'slug' => 'top']);
        $dressCategory = Category::factory()->create(['name' => 'Dress', 'slug' => 'dress']);

        $topProduct = Product::factory()->create(['category_id' => $topCategory->id, 'title' => 'Cotton Top']);
        $dressProduct = Product::factory()->create(['category_id' => $dressCategory->id, 'title' => 'Silk Dress']);

        $response = $this->get(route('catalog.index', ['category' => 'top']));

        $response->assertStatus(200);
        $response->assertSee('Cotton Top');
        $response->assertDontSee('Silk Dress');
    }

    public function test_cannot_add_more_items_to_cart_than_available_in_stock(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock' => 2,
        ]);

        $response = $this->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 5,
        ]);

        $response->assertSessionHas('error');
        $this->assertEmpty(session('cart'));
    }

    public function test_guest_can_place_order_and_stock_is_decremented(): void
    {
        Event::fake([OrderCreated::class]);

        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 100.00,
        ]);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size' => 'M',
            'stock' => 10,
        ]);

        // Добавляем 3 штуки в корзину
        $this->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 3,
        ])->assertSessionHas('success');

        // Оформляем заказ
        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Анна Иванова',
            'customer_phone' => '+375291234567',
            'shipping_address' => 'г. Минск, ул. Ленина, 1',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        // Проверяем запись заказа в БД
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Анна Иванова',
            'total_price' => 300.00,
        ]);

        // Проверяем списание остатка на складе (10 - 3 = 7)
        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'stock' => 7,
        ]);

        // Проверяем, что событие создания заказа отправилось
        Event::assertDispatched(OrderCreated::class);
        $this->assertEmpty(session('cart'));
    }
}

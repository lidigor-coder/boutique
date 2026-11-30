<?php

namespace App\Services;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class CartService
{
    protected string $sessionKey = 'cart';

    /**
     * Добавить вариацию товара в корзину с проверкой остатка
     */
    public function add(int $variantId, int $quantity = 1): void
    {
        $variant = ProductVariant::findOrFail($variantId);
        $cart = session()->get($this->sessionKey, []);

        $currentQty = $cart[$variantId] ?? 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $variant->stock) {
            throw new \Exception("На складе доступно только {$variant->stock} шт.");
        }

        $cart[$variantId] = $newQty;
        session()->put($this->sessionKey, $cart);
    }

    /**
     * Удалить позицию из корзины
     */
    public function remove(int $variantId): void
    {
        $cart = session()->get($this->sessionKey, []);
        unset($cart[$variantId]);
        session()->put($this->sessionKey, $cart);
    }

    /**
     * Получить детальную информацию по всем товарам в корзине
     */
    public function getItems(): Collection
    {
        $cart = session()->get($this->sessionKey, []);
        if (empty($cart)) {
            return collect();
        }

        $variants = ProductVariant::with('product.images')
            ->whereIn('id', array_keys($cart))
            ->get();

        return $variants->map(function (ProductVariant $variant) use ($cart) {
            $qty = $cart[$variant->id];
            return (object) [
                'variant' => $variant,
                'product' => $variant->product,
                'quantity' => $qty,
                'subtotal' => $variant->product->price * $qty,
            ];
        });
    }

    /**
     * Общая сумма корзины
     */
    public function getTotal(): float
    {
        return $this->getItems()->sum('subtotal');
    }

    /**
     * Очистить корзину
     */
    public function clear(): void
    {
        session()->forget($this->sessionKey);
    }
}

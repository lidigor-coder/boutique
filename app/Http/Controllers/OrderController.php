<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function create()
    {
        $items = $this->cart->getItems();
        if ($items->isEmpty()) {
            return redirect()->route('catalog.index')->with('error', 'Корзина пуста.');
        }

        return view('checkout.create', [
            'items' => $items,
            'total' => $this->cart->getTotal(),
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $items = $this->cart->getItems();
        if ($items->isEmpty()) {
            return redirect()->route('catalog.index');
        }

        try {
            $order = DB::transaction(function () use ($request, $items) {
                $order = Order::create([
                    'user_id' => auth()->id(), // null для гостя, ID для авторизованного
                    'status' => OrderStatus::Pending,
                    'total_price' => $this->cart->getTotal(),
                    ...$request->validated(),
                ]);

                foreach ($items as $item) {
                    // Блокируем строку вариации на время транзакции от одновременной покупки
                    $variant = ProductVariant::lockForUpdate()->findOrFail($item->variant->id);

                    if ($variant->stock < $item->quantity) {
                        throw new \Exception("Товар «{$item->product->title}» (размер {$variant->size}) закончился.");
                    }

                    // Списываем остаток со склада
                    $variant->decrement('stock', $item->quantity);

                    // Фиксируем позицию заказа с ценой на момент покупки
                    $order->items()->create([
                        'product_variant_id' => $variant->id,
                        'product_title' => $item->product->title,
                        'quantity' => $item->quantity,
                        'price_at_purchase' => $item->product->price,
                    ]);
                }

                return $order;
            });

            $this->cart->clear();
            \App\Events\OrderCreated::dispatch($order);


            return redirect()->route('home')->with('success', "Заказ №{$order->id} успешно оформлен!");

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}

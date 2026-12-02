@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-serif mb-6">Корзина</h1>

    @if ($items->isEmpty())
        <p class="text-stone-500">Ваша корзина пуста. <a href="{{ route('catalog.index') }}" class="underline">Перейти в
                каталог</a></p>
    @else
        <div class="bg-white border border-stone-200 p-6 mb-6">
            @foreach ($items as $item)
                <div class="flex items-center justify-between border-b py-4 last:border-b-0">
                    <div>
                        <div class="font-medium">{{ $item->product->title }}</div>
                        <div class="text-sm text-stone-500">Размер: {{ $item->variant->size }} | Цвет:
                            {{ $item->variant->color }}</div>
                    </div>
                    <div class="flex items-center gap-6">
                        <span>{{ $item->quantity }} шт. &times; ${{ $item->product->price }}</span>
                        <span class="font-semibold">${{ number_format($item->subtotal, 2) }}</span>
                        <form action="{{ route('cart.remove', $item->variant->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 text-sm hover:underline">Удалить</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="mt-6 flex justify-between items-center pt-4 border-t">
                <div class="text-xl font-semibold">Итого: ${{ number_format($total, 2) }}</div>
                <a href="{{ route('checkout.create') }}" class="bg-stone-900 text-white px-6 py-3 rounded">
                    Оформить заказ
                </a>
            </div>
        </div>
    @endif
@endsection

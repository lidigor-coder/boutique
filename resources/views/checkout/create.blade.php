@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-serif mb-6">Оформление заказа</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <form action="{{ route('checkout.store') }}" method="POST" class="bg-white p-6 border border-stone-200 space-y-4">
            @csrf
            <div>
                <label class="block text-sm mb-1">Ваше имя</label>
                <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}"
                    class="w-full border p-2 rounded" required>
                @error('customer_name')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Телефон</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}"
                    class="w-full border p-2 rounded" required>
                @error('customer_phone')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">Адрес доставки</label>
                <textarea name="shipping_address" rows="3" class="w-full border p-2 rounded" required>{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="bg-stone-900 text-white w-full py-3 rounded font-medium">
                Подтвердить заказ (${{ number_format($total, 2) }})
            </button>
        </form>

        <div class="bg-white p-6 border border-stone-200 h-fit">
            <h3 class="font-semibold mb-4">Ваш заказ</h3>
            @foreach ($items as $item)
                <div class="flex justify-between text-sm py-2 border-b">
                    <span>{{ $item->product->title }} ({{ $item->variant->size }}) &times; {{ $item->quantity }}</span>
                    <span>${{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
            <div class="mt-4 text-lg font-semibold flex justify-between">
                <span>К оплате:</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
        </div>
    </div>
@endsection

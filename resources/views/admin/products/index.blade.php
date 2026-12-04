@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-serif">Админка: Товары</h1>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-stone-500 underline">&larr; Перейти к заказам</a>
        </div>
        <a href="{{ route('admin.products.create') }}"
            class="bg-stone-900 text-white px-5 py-2.5 text-xs uppercase tracking-wider">
            + Добавить товар
        </a>
    </div>

    <div class="bg-white border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-100 border-b text-xs uppercase text-stone-500">
                <tr>
                    <th class="p-4">Фото</th>
                    <th class="p-4">Название</th>
                    <th class="p-4">Категория</th>
                    <th class="p-4">Цена</th>
                    <th class="p-4">Общий остаток</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr class="border-b">
                        <td class="p-4">
                            <img src="{{ $product->main_image_url }}" alt=""
                                class="w-12 h-16 object-cover bg-stone-100">
                        </td>
                        <td class="p-4 font-medium">{{ $product->title }}</td>
                        <td class="p-4 text-stone-500">{{ $product->category->name }}</td>
                        <td class="p-4 font-semibold">${{ $product->price }}</td>
                        <td class="p-4">{{ $product->variants->sum('stock') }} шт.</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection

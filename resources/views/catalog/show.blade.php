@extends('layouts.app')

@section('content')
    <div class="bg-white p-8 border border-stone-200 grid grid-cols-1 md:grid-cols-2 gap-10">
        <!-- Левая колонка: большое фото товара -->
        <div class="aspect-[3/4] bg-stone-100 overflow-hidden">
            <img src="{{ $product->main_image_url }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
        </div>

        <!-- Правая колонка: описание и выбор размера -->
        <div class="flex flex-col justify-center">
            <div class="text-xs uppercase tracking-widest text-stone-400 mb-2">
                {{ $product->category->name }} / {{ $product->season?->name }}
            </div>
            <h1 class="text-3xl font-serif mb-4 text-stone-900">{{ $product->title }}</h1>

            <div class="text-2xl font-medium mb-6">
                ${{ $product->price }}
                @if ($product->old_price)
                    <span class="text-base text-stone-400 line-through ml-2">${{ $product->old_price }}</span>
                @endif
            </div>

            <p class="text-stone-600 text-sm leading-relaxed mb-8">{{ $product->description }}</p>

            <!-- Форма добавления в корзину -->
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs uppercase tracking-wider text-stone-500 mb-2">Выберите размер:</label>
                    <select name="variant_id"
                        class="border border-stone-300 p-3 w-full max-w-xs text-sm focus:outline-none focus:border-stone-900"
                        required>
                        @foreach ($product->variants as $variant)
                            <option value="{{ $variant->id }}" @disabled($variant->stock === 0)>
                                Размер {{ $variant->size }} ({{ $variant->color }}) —
                                {{ $variant->stock > 0 ? "в наличии: {$variant->stock} шт." : 'нет в наличии' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-4">
                    <input type="number" name="quantity" value="1" min="1" max="10"
                        class="border border-stone-300 p-3 w-20 text-sm text-center">
                    <button type="submit"
                        class="bg-stone-900 text-white text-xs uppercase tracking-widest px-8 py-3.5 hover:bg-stone-700 transition">
                        Добавить в корзину
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

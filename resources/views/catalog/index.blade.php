@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- Сайдбар фильтров -->
        <aside class="bg-white p-5 border border-stone-200 h-fit">
            <h3 class="font-semibold mb-4">Фильтры</h3>
            <form method="GET" action="{{ route('catalog.index') }}" class="space-y-4 text-sm">
                <div>
                    <label class="block mb-1 text-stone-600">Поиск</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full border p-2 rounded"
                        placeholder="Название...">
                </div>

                <div>
                    <label class="block mb-1 text-stone-600">Категория</label>
                    <select name="category" class="w-full border p-2 rounded">
                        <option value="">Все категории</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') == $cat->slug)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 text-stone-600">Сезон</label>
                    <select name="season" class="w-full border p-2 rounded">
                        <option value="">Все сезоны</option>
                        @foreach ($seasons as $season)
                            <option value="{{ $season->slug }}" @selected(request('season') == $season->slug)>{{ $season->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 text-stone-600">Размер (в наличии)</label>
                    <select name="size" class="w-full border p-2 rounded">
                        <option value="">Любой</option>
                        @foreach (['XS', 'S', 'M', 'L', 'XL'] as $sz)
                            <option value="{{ $sz }}" @selected(request('size') == $sz)>{{ $sz }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-stone-900 text-white px-4 py-2 rounded w-full">Применить</button>
                    <a href="{{ route('catalog.index') }}" class="border px-3 py-2 rounded text-center">Сброс</a>
                </div>
            </form>
        </aside>

        <!-- Сетка товаров -->
        <div class="md:col-span-3">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="group block">
                        <div class="aspect-[3/4] bg-stone-200 overflow-hidden mb-3 relative">
                            @if ($product->images->isNotEmpty())
                                <img src="{{ $product->main_image_url }}" alt="{{ $product->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center text-stone-400 text-xs uppercase tracking-widest">
                                    No Image</div>
                            @endif
                        </div>
                        <div class="text-[11px] uppercase tracking-wider text-stone-400">{{ $product->category->name }}
                        </div>
                        <h3 class="text-sm font-normal text-stone-900 mt-0.5 truncate">{{ $product->title }}</h3>
                        <div class="mt-1 flex items-center gap-2 text-sm">
                            <span class="font-medium">${{ $product->price }}</span>
                            @if ($product->old_price)
                                <span class="text-xs text-stone-400 line-through">${{ $product->old_price }}</span>
                            @endif
                        </div>
                    </a>

                @empty
                    <p class="col-span-3 text-stone-500">Товары по заданным фильтрам не найдены.</p>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection

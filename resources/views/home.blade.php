@extends('layouts.app')

@section('content')
    <!-- Сезоны -->
    <section class="mb-12">
        <h2 class="text-2xl font-serif text-center mb-6">Season Collections</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($seasons as $season)
                <a href="{{ route('catalog.index', ['season' => $season->slug]) }}"
                    class="bg-stone-200 h-48 flex items-center justify-center text-xl font-medium hover:bg-stone-300 transition">
                    {{ $season->name }}
                </a>
            @endforeach
        </div>
    </section>

    <!-- Хиты продаж -->
    <section class="mb-12">
        <h2 class="text-2xl font-serif text-center mb-6">Our Best Seller</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($bestsellers as $product)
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
                    <div class="text-[11px] uppercase tracking-wider text-stone-400">{{ $product->category->name }}</div>
                    <h3 class="text-sm font-normal text-stone-900 mt-0.5 truncate">{{ $product->title }}</h3>
                    <div class="mt-1 flex items-center gap-2 text-sm">
                        <span class="font-medium">${{ $product->price }}</span>
                        @if ($product->old_price)
                            <span class="text-xs text-stone-400 line-through">${{ $product->old_price }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <div class="text-center">
        <a href="{{ route('catalog.index') }}"
            class="inline-block border border-stone-900 px-8 py-3 text-sm hover:bg-stone-900 hover:text-white transition">
            Смотреть весь каталог
        </a>
    </div>
@endsection

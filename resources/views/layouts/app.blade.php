<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEJIWOO — Minimalist Fashion</title>
    <script src="https://tailwindcss.com"></script>
    <link rel="preconnect" href="https://googleapis.com">
    <link
        href="https://googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-[#FAF9F6] text-stone-800 flex flex-col min-h-screen antialiased">

    <!-- Шапка -->
    <header class="bg-[#FAF9F6]/90 backdrop-blur-md border-b border-stone-200/80 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-serif tracking-[0.25em] uppercase text-stone-900">
                MEJIWOO
            </a>

            <nav class="hidden sm:flex gap-8 text-xs uppercase tracking-widest text-stone-600">
                <a href="{{ route('home') }}" class="hover:text-stone-950 transition">Главная</a>
                <a href="{{ route('catalog.index') }}" class="hover:text-stone-950 transition">Каталог</a>
                <a href="{{ route('catalog.index', ['season' => 'spring']) }}"
                    class="hover:text-stone-950 transition">Весна</a>
                <a href="{{ route('catalog.index', ['season' => 'summer']) }}"
                    class="hover:text-stone-950 transition">Лето</a>
                @if (auth()->user()?->is_admin)
                    <a href="{{ route('admin.orders.index') }}"
                        class="text-amber-700 font-medium hover:text-amber-900 transition">
                        Админка
                    </a>
                @endif

            </nav>

            <a href="{{ route('cart.index') }}"
                class="text-xs uppercase tracking-widest border border-stone-800 px-5 py-2.5 hover:bg-stone-900 hover:text-white transition">
                Корзина ({{ count(session('cart', [])) }})
            </a>
        </div>
    </header>

    <!-- Уведомления -->
    <div class="max-w-6xl mx-auto px-6 mt-4 w-full">
        @if (session('success'))
            <div class="bg-stone-900 text-white text-sm px-5 py-3.5 tracking-wide">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-5 py-3.5">{{ session('error') }}</div>
        @endif
    </div>

    <!-- Основной контент -->
    <main class="max-w-6xl mx-auto px-6 py-10 flex-grow w-full">
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 py-10 text-center text-xs tracking-widest uppercase text-stone-400">
        &copy; {{ date('Y') }} MEJIWOO &bull; Laravel Portfolio Project
    </footer>
</body>

</html>

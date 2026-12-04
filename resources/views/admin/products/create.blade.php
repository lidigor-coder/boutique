@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-serif mb-6">Добавить новый товар</h1>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-6 border border-stone-200 space-y-5 max-w-2xl">
        @csrf
        <div>
            <label class="block text-sm mb-1">Название товара</label>
            <input type="text" name="title" class="w-full border p-2 rounded" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm mb-1">Категория</label>
                <select name="category_id" class="w-full border p-2 rounded" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Сезон</label>
                <select name="season_id" class="w-full border p-2 rounded">
                    <option value="">Без сезона</option>
                    @foreach ($seasons as $season)
                        <option value="{{ $season->id }}">{{ $season->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm mb-1">Цена ($)</label>
                <input type="number" step="0.01" name="price" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Старая цена (необязательно)</label>
                <input type="number" step="0.01" name="old_price" class="w-full border p-2 rounded">
            </div>
        </div>

        <div>
            <label class="block text-sm mb-1">Фото товара</label>
            <input type="file" name="image" accept="image/*" class="w-full border p-2 rounded text-sm">
        </div>

        <div>
            <label class="block text-sm mb-1">Описание</label>
            <textarea name="description" rows="3" class="w-full border p-2 rounded"></textarea>
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_bestseller" value="1">
            <span>Отметить как Хит продаж (Best Seller)</span>
        </label>

        <!-- Блок вариаций (размеры/остатки) -->
        <div class="border-t pt-4">
            <div class="flex justify-between items-center mb-3">
                <span class="font-medium text-sm">Вариации (Размеры и остатки)</span>
                <button type="button" onclick="addVariantRow()"
                    class="text-xs border border-stone-800 px-3 py-1 hover:bg-stone-900 hover:text-white">
                    + Добавить размер
                </button>
            </div>

            <div id="variants-container" class="space-y-2">
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" name="variants[0][size]" placeholder="Размер (S)"
                        class="border p-2 rounded text-sm" required>
                    <input type="text" name="variants[0][color]" placeholder="Цвет (Beige)"
                        class="border p-2 rounded text-sm" required>
                    <input type="number" name="variants[0][stock]" placeholder="Остаток (10)"
                        class="border p-2 rounded text-sm" required>
                </div>
            </div>
        </div>

        <button type="submit" class="bg-stone-900 text-white px-6 py-3 rounded text-sm uppercase tracking-wider">
            Сохранить товар
        </button>
    </form>

    <script>
        let variantIndex = 1;

        function addVariantRow() {
            const container = document.getElementById('variants-container');
            const row = document.createElement('div');
            row.className = 'grid grid-cols-3 gap-2';
            row.innerHTML = `
                <input type="text" name="variants[${variantIndex}][size]" placeholder="Размер (M)" class="border p-2 rounded text-sm" required>
                <input type="text" name="variants[${variantIndex}][color]" placeholder="Цвет" class="border p-2 rounded text-sm" required>
                <input type="number" name="variants[${variantIndex}][stock]" placeholder="Остаток" class="border p-2 rounded text-sm" required>
            `;
            container.appendChild(row);
            variantIndex++;
        }
    </script>
@endsection

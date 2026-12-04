<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'variants', 'images'])->latest()->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::all(),
            'seasons' => Season::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'season_id' => ['nullable', 'exists:seasons,id'],
            'price' => ['required', 'numeric', 'min:1'],
            'old_price' => ['nullable', 'numeric', 'gt:price'],
            'description' => ['nullable', 'string'],
            'is_bestseller' => ['boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size' => ['required', 'string', 'max:10'],
            'variants.*.color' => ['required', 'string', 'max:50'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $product = Product::create([
                'category_id' => $data['category_id'],
                'season_id' => $data['season_id'] ?? null,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . rand(100, 999),
                'price' => $data['price'],
                'old_price' => $data['old_price'] ?? null,
                'description' => $data['description'] ?? null,
                'is_bestseller' => $request->boolean('is_bestseller'),
            ]);

            // Загрузка фото в storage/app/public/products
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'is_main' => true,
                    'sort_order' => 0,
                ]);
            }

            // Создание вариаций (SKU)
            foreach ($data['variants'] as $variant) {
                $product->variants()->create([
                    'size' => strtoupper($variant['size']),
                    'color' => $variant['color'],
                    'sku' => strtoupper(Str::random(8)),
                    'stock' => $variant['stock'],
                ]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Товар и его вариации успешно созданы!');
    }
}

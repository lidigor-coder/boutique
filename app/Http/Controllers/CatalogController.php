<?php

namespace App\Http\Controllers;

use App\Filters\ProductFilter;
use App\Models\Category;
use App\Models\Product;
use App\Models\Season;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $filter = new ProductFilter($request);

        $products = $filter->apply(Product::query())
            ->with(['images', 'category', 'variants'])
            ->paginate(12)
            ->withQueryString(); // Сохраняет параметры фильтра при переключении страниц

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::all(),
            'seasons' => Season::all(),
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['images', 'variants', 'category', 'season', 'reviews.user']);

        return view('catalog.show', compact('product'));
    }
}

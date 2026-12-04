<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\ProductFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filter = new ProductFilter($request);

        $products = $filter->apply(Product::query())
            ->with(['category', 'images'])
            ->paginate(10)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images', 'variants']);

        return new ProductResource($product);
    }
}

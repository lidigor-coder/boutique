<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Review;
use App\Models\Season;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'seasons' => Season::all(),
            'categories' => Category::all(),
            'bestsellers' => Product::bestsellers()->with('images', 'category')->take(4)->get(),
            'products' => Product::with('images', 'category')->latest()->take(8)->get(),
            'collections' => Collection::take(4)->get(),
            'reviews' => Review::where('is_approved', true)->with('user', 'product')->latest()->take(3)->get(),
        ]);
    }
}

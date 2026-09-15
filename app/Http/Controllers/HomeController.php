<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

/**
 * Original: main.php. Only ever loaded the categories list; the featured/
 * trending product rails below now pull from the products table instead
 * of being empty placeholders.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'categories' => Category::orderBy('name')->get(),
            'featuredProducts' => Product::with(['category', 'seller'])
                ->where('is_featured', true)
                ->latest()
                ->take(8)
                ->get(),
            'trendingProducts' => Product::with(['category', 'seller'])
                ->where('is_trending', true)
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}

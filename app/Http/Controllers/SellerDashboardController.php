<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $products = $user->products();

        $categoryStats = $user->products()
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name, COUNT(products.id) as product_count, SUM(products.stock) as total_stock')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('product_count')
            ->get();

        return view('seller.dashboard', [
            'totalProducts' => (clone $products)->count(),
            'inventoryValue' => (clone $products)->selectRaw('SUM(price * stock) as total')->value('total') ?? 0,
            'totalStock' => (clone $products)->sum('stock'),
            'categoryStats' => $categoryStats,
            'recentProducts' => (clone $products)->with('category')->latest()->take(5)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerReviewRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Original: item.php (browse/filter/list + inline review form) and
 * get-product-details.php (an AJAX-loaded HTML fragment for the product
 * popup). Both are reproduced faithfully as a listing page + a fragment
 * endpoint the frontend still fetches for the popup, so the existing
 * "click a card to see details" UX is preserved.
 *
 * Fixed along the way: the original built its WHERE clause by
 * concatenating $category_filter and $search_query directly into the SQL
 * string (only partially mitigated by sanitizeInput's escaping). Eloquent
 * query bindings replace that entirely — no string-built SQL anywhere here.
 */
class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categoryId = $request->integer('category');
        $search = trim((string) $request->string('search'));

        $sort = $request->input('sort');
        $priceSorts = ['price-low' => 'asc', 'price-high' => 'desc'];
        $sort = is_string($sort) && isset($priceSorts[$sort]) ? $sort : 'newest';

        $products = Product::with(['category', 'seller'])
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($sort !== 'newest', fn ($query) => $query->orderBy('price', $priceSorts[$sort]))
            ->latest()
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'categoryId' => $categoryId,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    /**
     * AJAX fragment for the product detail popup (was get-product-details.php).
     */
    public function show(Request $request, Product $product): View
    {
        $product->load(['category', 'seller']);

        $reviews = SellerReview::with('reviewer')
            ->where('seller_id', $product->user_id)
            ->latest()
            ->get();

        $isOwnProduct = false;
        $canMessage = false;
        $canReview = false;
        $hasReviewed = false;

        if ($user = $request->user()) {
            $isOwnProduct = $user->id === $product->user_id;
            $canMessage = ! $isOwnProduct;

            $canReview = Order::where('user_id', $user->id)
                ->where('seller_id', $product->user_id)
                ->where('product_id', $product->id)
                ->where('status', 'completed')
                ->exists();

            $hasReviewed = SellerReview::where('reviewer_id', $user->id)
                ->where('seller_id', $product->user_id)
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('products.show-fragment', compact(
            'product', 'reviews', 'isOwnProduct', 'canMessage', 'canReview', 'hasReviewed'
        ));
    }

    /**
     * Original: the submit_review branch of item.php.
     */
    public function storeReview(SellerReviewRequest $request): RedirectResponse
    {
        $reviewerId = $request->user()->id;
        $sellerId = $request->integer('seller_id');
        $productId = $request->integer('product_id');

        $purchased = Order::where('user_id', $reviewerId)
            ->where('seller_id', $sellerId)
            ->where('product_id', $productId)
            ->where('status', 'completed')
            ->exists();

        if (! $purchased) {
            return back()->withErrors(['review' => 'You can only review sellers you have purchased from!']);
        }

        $alreadyReviewed = SellerReview::where('seller_id', $sellerId)
            ->where('reviewer_id', $reviewerId)
            ->where('product_id', $productId)
            ->exists();

        if ($alreadyReviewed) {
            return back()->withErrors(['review' => 'You have already reviewed this seller for this product!']);
        }

        SellerReview::create([
            'seller_id' => $sellerId,
            'reviewer_id' => $reviewerId,
            'product_id' => $productId,
            'rating' => $request->integer('rating'),
            'comment' => $request->string('comment'),
        ]);

        $stats = SellerReview::where('seller_id', $sellerId)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as review_count')
            ->first();

        \App\Models\User::where('id', $sellerId)->update([
            'rating' => round((float) $stats->avg_rating, 1),
            'reviews_count' => $stats->review_count,
        ]);

        return back()->with('status', 'Review submitted successfully!');
    }
}

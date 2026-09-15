<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * NEW — the `wishlist` table existed in the original database schema
 * (with a user_id/product_id pair and full foreign keys) but was never
 * read or written by any of the 24 original PHP files: no button, no
 * page, nothing. This controller + its two views are the only feature
 * in this conversion invented from an unused table rather than ported
 * from working code.
 */
class WishlistController extends Controller
{
    public function index(): View
    {
        $items = Wishlist::with('product.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('wishlist.index', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['product_id' => ['required', 'exists:products,id']]);

        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->integer('product_id'),
        ]);

        return back()->with('status', 'Added to wishlist!');
    }

    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        abort_unless($wishlist->user_id === Auth::id(), 403);

        $wishlist->delete();

        return back()->with('status', 'Removed from wishlist.');
    }
}

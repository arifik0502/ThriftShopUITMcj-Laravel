<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Original: cart.php. Fixed here: removing an item was a bare GET link
 * (`cart.php?remove=5`) with zero CSRF protection — a state-changing
 * action reachable from any third-party page. It's now a POST route.
 */
class CartController extends Controller
{
    public function index(): View
    {
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $items->sum(fn (CartItem $item) => $item->subtotal());

        return view('cart.index', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['product_id' => ['required', 'exists:products,id']]);

        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->integer('product_id'))
            ->first();

        if ($existing) {
            $existing->increment('quantity');
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->integer('product_id'),
                'quantity' => 1,
            ]);
        }

        return back()->with('status', 'Product added to cart!');
    }

    public function update(Request $request, CartItem $cart): RedirectResponse
    {
        abort_unless($cart->user_id === Auth::id(), 403);

        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $quantity = $request->integer('quantity');

        if ($quantity <= $cart->product->stock) {
            $cart->update(['quantity' => $quantity]);
        } else {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        return back();
    }

    public function destroy(CartItem $cart): RedirectResponse
    {
        abort_unless($cart->user_id === Auth::id(), 403);

        $cart->delete();

        return redirect()->route('cart.index');
    }
}

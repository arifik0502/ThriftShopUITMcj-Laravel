<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmationMail;
use App\Mail\PaymentSuccessMail;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * NEW — this whole controller did not exist in the original app.
 *
 * The original schema had `orders` and `order_items` tables, config.php
 * defined DUITNOW_MERCHANT_ID / DUITNOW_API_KEY placeholder constants,
 * and mailer.php shipped sendOrderConfirmation() / sendPaymentSuccessEmail()
 * — but no PHP file anywhere ever ran an INSERT INTO orders. The cart
 * page had no "place order" button; it was a dead end. track.php read
 * orders that nothing could ever create.
 *
 * This controller creates one Order (+ OrderItem rows) per seller from
 * the cart contents, decrements stock, empties the cart, and simulates a
 * DuitNow payment confirmation (no real gateway credentials existed in
 * the original, so this is a stand-in for wiring up a real one later —
 * see config/services.php).
 */
class CheckoutController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $items = CartItem::with('product.seller')->where('user_id', Auth::id())->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        foreach ($items as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')->withErrors([
                    'cart' => "Not enough stock for \"{$item->product->title}\".",
                ]);
            }
        }

        $total = $items->sum(fn (CartItem $item) => $item->subtotal());

        return view('cart.checkout', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'shipping_address' => ['required', 'string', 'max:500'],
        ]);

        $items = CartItem::with('product')->where('user_id', Auth::id())->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $orders = DB::transaction(function () use ($items, $request) {
            $ordersBySeller = [];

            // One order per seller, mirroring how the `orders` table
            // already models a single seller_id per order.
            foreach ($items->groupBy(fn (CartItem $item) => $item->product->user_id) as $sellerId => $sellerItems) {
                if ($sellerItems->contains(fn (CartItem $item) => $item->quantity > $item->product->stock)) {
                    abort(422, 'Stock changed before checkout completed. Please review your cart.');
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'product_id' => $sellerItems->first()->product_id,
                    'seller_id' => $sellerId,
                    'quantity' => $sellerItems->sum('quantity'),
                    'total_amount' => $sellerItems->sum(fn (CartItem $item) => $item->subtotal()),
                    'status' => 'pending',
                    'payment_method' => 'DuitNow',
                    'shipping_address' => $request->string('shipping_address'),
                ]);

                foreach ($sellerItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price,
                    ]);

                    $item->product->decrement('stock', $item->quantity);
                }

                $ordersBySeller[] = $order;
            }

            CartItem::where('user_id', Auth::id())->delete();

            return $ordersBySeller;
        });

        foreach ($orders as $order) {
            Mail::to(Auth::user()->email)->send(new OrderConfirmationMail($order));
        }

        // Simulated DuitNow confirmation — no real payment gateway
        // credentials existed in the original app (see config/services.php).
        $paymentReference = 'DN'.Str::upper(Str::random(10));

        foreach ($orders as $order) {
            $order->update(['status' => 'completed']);
            Mail::to(Auth::user()->email)->send(new PaymentSuccessMail($order, $paymentReference));
        }

        return redirect()->route('orders.index')->with('status', 'Payment successful! Your order is being processed.');
    }
}

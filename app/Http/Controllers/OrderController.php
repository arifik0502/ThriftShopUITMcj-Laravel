<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Original: track.php. getOrderTimeline() there referenced statuses
 * ('paid','shipped','delivered','rated') that the orders table's status
 * enum never actually had (only pending/completed/cancelled exist) —
 * reproduced against the real enum instead; see Order::timeline().
 */
class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['product', 'seller'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}
